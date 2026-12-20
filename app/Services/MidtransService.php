<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled($this->serverKey()) && filled($this->clientKey());
    }

    public function clientKey(): ?string
    {
        $key = config('services.midtrans.client_key');

        return is_string($key) && $key !== '' ? $key : null;
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function statusApiUrl(string $orderId): string
    {
        $base = $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        return "{$base}/".urlencode($orderId).'/status';
    }

    public function createSnapToken(Booking $booking, string $orderId): array
    {
        $serverKey = $this->serverKey();
        if (! $serverKey) {
            throw new RuntimeException('Midtrans server key is not configured.');
        }

        $booking->loadMissing(['user', 'court.venue', 'slots']);

        $remainingMinutes = max(
            1,
            (int) now()->diffInMinutes($booking->expires_at ?? now()->addMinutes(15), false)
        );

        $slotCount = max(1, $booking->slots->count());
        $unitPrice = (int) $booking->court->price_per_hour;

        if ($slotCount * $unitPrice !== (int) $booking->total_price) {
            $unitPrice = (int) $booking->total_price;
            $slotCount = 1;
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => Str::limit($booking->user->name, 50, ''),
                'email' => $booking->user->email,
                'phone' => $booking->user->phone ?? '',
            ],
            'item_details' => [
                [
                    'id' => 'COURT-'.$booking->court_id,
                    'price' => $unitPrice,
                    'quantity' => $slotCount,
                    'name' => Str::limit($booking->court->venue->name.' - '.$booking->court->name, 50, ''),
                ],
            ],
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => $remainingMinutes,
            ],
            'callbacks' => [
                'finish' => route('customer.bookings.show', $booking),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(15)
            ->post($this->snapApiUrl(), $payload);

        if (! $response->successful() || empty($response->json('token'))) {
            Log::warning('Midtrans Snap token creation failed', [
                'booking_code' => $booking->booking_code,
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException('Unable to create Midtrans Snap transaction.');
        }

        return [
            'token' => (string) $response->json('token'),
            'redirect_url' => $response->json('redirect_url') ? (string) $response->json('redirect_url') : null,
        ];
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = $this->serverKey();
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if (! $serverKey || $orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function fetchTransactionStatus(string $orderId): ?array
    {
        $serverKey = $this->serverKey();
        if (! $serverKey || $orderId === '') {
            return null;
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->get($this->statusApiUrl($orderId));

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    public function applyNotification(array $payload): ?Payment
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        if ($orderId === '') {
            return null;
        }

        return DB::transaction(function () use ($orderId, $payload): ?Payment {
            $payment = Payment::query()
                ->where('gateway_reference', $orderId)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                $bookingFallback = Booking::query()
                    ->where('booking_code', $orderId)
                    ->first();

                if (! $bookingFallback) {
                    return null;
                }

                $payment = Payment::query()
                    ->where('booking_id', $bookingFallback->id)
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();
            }

            if (! $payment) {
                return null;
            }

            $booking = Booking::query()
                ->whereKey($payment->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (isset($payload['gross_amount']) && (int) round((float) $payload['gross_amount']) !== (int) $payment->amount) {
                Log::warning('Midtrans gross_amount mismatch', [
                    'order_id' => $orderId,
                    'expected' => $payment->amount,
                    'received' => $payload['gross_amount'],
                ]);

                return $payment->setRelation('booking', $booking);
            }

            $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
            $fraudStatus = isset($payload['fraud_status']) ? strtolower((string) $payload['fraud_status']) : null;
            $paymentType = isset($payload['payment_type']) && $payload['payment_type'] !== ''
                ? (string) $payload['payment_type']
                : null;

            if ($paymentType !== null) {
                $payment->payment_type = $paymentType;
            }

            if ($booking->status === BookingStatus::Paid) {
                if ($payment->payment_status !== 'settlement') {
                    $payment->payment_status = 'settlement';
                }
                $payment->paid_at ??= now();
                $payment->save();

                return $payment->setRelation('booking', $booking);
            }

            $isSettled = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && in_array($fraudStatus, [null, '', 'accept'], true));

            if ($isSettled) {
                $payment->payment_status = 'settlement';
                $payment->paid_at ??= now();
                $booking->status = BookingStatus::Paid;
            } elseif ($transactionStatus === 'pending') {
                $payment->payment_status = 'pending';
            } elseif ($transactionStatus === 'expire') {
                $payment->payment_status = 'expire';
                if ($booking->status === BookingStatus::Pending) {
                    $booking->status = BookingStatus::Expired;
                }
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'failure'], true)) {
                $payment->payment_status = $transactionStatus;
                if ($booking->status === BookingStatus::Pending) {
                    $booking->status = BookingStatus::Cancelled;
                }
            }

            $payment->save();
            $booking->save();

            return $payment->setRelation('booking', $booking);
        });
    }

    private function serverKey(): ?string
    {
        $key = config('services.midtrans.server_key');

        return is_string($key) && $key !== '' ? $key : null;
    }

    private function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }
}
