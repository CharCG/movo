<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function show(Request $request, Booking $booking, MidtransService $midtrans): View|RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->expireIfOverdue()) {
            return redirect()
                ->route('customer.bookings.show', $booking)
                ->with('warning', __('customer.bookings.expired_notice'));
        }

        if ($booking->status !== BookingStatus::Pending) {
            return redirect()
                ->route('customer.bookings.show', $booking)
                ->with($booking->status === BookingStatus::Paid ? 'success' : 'warning', match ($booking->status) {
                    BookingStatus::Paid => __('customer.detail.paid_title'),
                    BookingStatus::Expired => __('customer.bookings.expired_notice'),
                    default => __('customer.bookings.cancelled_success'),
                });
        }

        $booking->load([
            'court.venue.sportCategory',
            'slots' => fn ($q) => $q->orderBy('start_time'),
            'latestPayment',
        ]);

        return view('customer.bookings.checkout', [
            'booking' => $booking,
            'snapToken' => $booking->latestPayment?->payment_status === 'pending'
                ? $booking->latestPayment->snap_token
                : null,
            'midtransClientKey' => $midtrans->clientKey(),
            'midtransSnapUrl' => $midtrans->snapJsUrl(),
            'midtransConfigured' => $midtrans->isConfigured(),
        ]);
    }

    public function pay(Request $request, Booking $booking, MidtransService $midtrans): JsonResponse|RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->expireIfOverdue() || $booking->status !== BookingStatus::Pending) {
            $redirectUrl = route('customer.bookings.show', $booking);
            $request->session()->flash($booking->status === BookingStatus::Paid ? 'success' : 'warning', match ($booking->status) {
                BookingStatus::Paid => __('customer.detail.paid_title'),
                BookingStatus::Expired => __('customer.bookings.expired_notice'),
                default => __('customer.bookings.cancelled_success'),
            });

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => match ($booking->status) {
                        BookingStatus::Paid => __('customer.detail.paid_title'),
                        BookingStatus::Expired => __('customer.bookings.expired_notice'),
                        default => __('customer.bookings.cancelled_success'),
                    },
                    'redirect_url' => $redirectUrl,
                ], 422);
            }

            return redirect($redirectUrl);
        }

        if (! $midtrans->isConfigured()) {
            Log::error('Midtrans payment gateway credentials are not configured.');
            $message = __('customer.checkout.token_error');
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 503);
            }

            return back()->with('error', $message);
        }

        $booking->loadMissing('latestPayment');

        $payment = $booking->latestPayment;
        $canReuse = $payment
            && $payment->payment_status === 'pending'
            && filled($payment->snap_token)
            && (int) $payment->amount === (int) $booking->total_price;

        $redirectUrl = null;

        if (! $canReuse) {
            $booking->loadMissing(['user', 'court.venue', 'slots']);
            $orderId = $booking->booking_code.'-'.now()->timestamp;

            try {
                $snap = $midtrans->createSnapToken($booking, $orderId);
            } catch (Throwable) {
                $message = __('customer.checkout.token_error');
                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 502);
                }

                return back()->with('error', $message);
            }

            $payment = Payment::query()->create([
                'booking_id' => $booking->id,
                'gateway_reference' => $orderId,
                'amount' => (int) $booking->total_price,
                'snap_token' => $snap['token'],
                'payment_status' => 'pending',
            ]);

            $redirectUrl = $snap['redirect_url'];
        }

        if ($request->expectsJson()) {
            return response()->json([
                'snap_token' => $payment->snap_token,
                'redirect_url' => $redirectUrl,
                'order_id' => $payment->gateway_reference,
            ]);
        }

        return $redirectUrl
            ? redirect()->away($redirectUrl)
            : redirect()->route('customer.checkout.show', $booking);
    }

    public function sync(Request $request, Booking $booking, MidtransService $midtrans): JsonResponse|RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->loadMissing('latestPayment');
        $payment = $booking->latestPayment;

        if ($payment && $payment->gateway_reference && $midtrans->isConfigured()) {
            $statusPayload = $midtrans->fetchTransactionStatus($payment->gateway_reference);
            if ($statusPayload) {
                $midtrans->applyNotification($statusPayload);
                $booking->refresh();
            }
        }

        $booking->expireIfOverdue();

        $detailUrl = route('customer.bookings.show', $booking);

        if ($booking->status !== BookingStatus::Pending) {
            $request->session()->flash($booking->status === BookingStatus::Paid ? 'success' : 'warning', match ($booking->status) {
                BookingStatus::Paid => __('customer.detail.paid_title'),
                BookingStatus::Expired => __('customer.bookings.expired_notice'),
                default => __('customer.bookings.cancelled_success'),
            });
        }

        if ($request->expectsJson()) {
            $message = match ($booking->status) {
                BookingStatus::Paid => __('customer.checkout.status_updated_paid'),
                BookingStatus::Pending => __('customer.checkout.status_still_pending'),
                default => __('customer.checkout.status_updated_other'),
            };

            return response()->json([
                'status' => $booking->status->value,
                'message' => $message,
                'redirect_url' => $booking->status !== BookingStatus::Pending ? $detailUrl : null,
            ]);
        }

        if ($booking->status !== BookingStatus::Pending) {
            return redirect($detailUrl);
        }

        return back()->with('warning', __('customer.checkout.status_still_pending'));
    }
}
