<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Court;
use App\Services\MidtransService;
use App\Services\SlotAvailabilityService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        Booking::expireOverdue(userId: $userId);

        $tab = $request->query('tab') === 'past' ? 'past' : 'upcoming';
        $today = now()->toDateString();

        $upcomingFilter = static function (Builder $query) use ($today): void {
            $query->where('status', BookingStatus::Pending->value)
                ->orWhere(function (Builder $paid) use ($today): void {
                    $paid->where('status', BookingStatus::Paid->value)
                        ->whereDate('booking_date', '>=', $today);
                });
        };

        $pastFilter = static function (Builder $query) use ($today): void {
            $query->whereIn('status', [BookingStatus::Expired->value, BookingStatus::Cancelled->value])
                ->orWhere(function (Builder $paid) use ($today): void {
                    $paid->where('status', BookingStatus::Paid->value)
                        ->whereDate('booking_date', '<', $today);
                });
        };

        $baseQuery = Booking::query()->where('user_id', $userId);

        $bookings = (clone $baseQuery)
            ->with(['court.venue.sportCategory', 'slots'])
            ->where($tab === 'past' ? $pastFilter : $upcomingFilter)
            ->when(
                $tab === 'past',
                fn (Builder $q) => $q->orderByDesc('booking_date')->orderByDesc('id'),
                fn (Builder $q) => $q->orderBy('booking_date')->orderByDesc('id')
            )
            ->paginate(10)
            ->withQueryString();

        $inactiveCount = $baseQuery
            ->where($tab === 'past' ? $upcomingFilter : $pastFilter)
            ->count();

        return view('customer.bookings.index', [
            'bookings' => $bookings,
            'tab' => $tab,
            'upcomingCount' => $tab === 'upcoming' ? $bookings->total() : $inactiveCount,
            'pastCount' => $tab === 'past' ? $bookings->total() : $inactiveCount,
        ]);
    }

    public function store(Request $request, SlotAvailabilityService $slotService): RedirectResponse
    {
        $validated = $request->validate([
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'slots' => ['required', 'array', 'min:1', 'max:8'],
            'slots.*' => ['required', 'date_format:H:i', 'distinct'],
        ]);

        $court = Court::query()->with('venue')->findOrFail($validated['court_id']);

        if (! $court->is_active || ! $court->venue?->is_active) {
            return back()->withErrors([
                'slots' => __('customer.bookings.court_unavailable'),
            ]);
        }

        $bookingDate = $validated['booking_date'];
        $requestedStarts = collect($validated['slots'])->unique()->sort()->values();

        $booking = DB::transaction(function () use ($request, $court, $bookingDate, $requestedStarts, $slotService): Booking {
            Booking::expireOverdue(courtId: $court->id);

            $lockedCourt = Court::query()->whereKey($court->id)->lockForUpdate()->firstOrFail();
            $lockedCourt->setRelation('venue', $court->venue);

            $slotsByStart = collect($slotService->forCourtOnDate($lockedCourt, $bookingDate))
                ->keyBy('start');

            $pickedSlots = [];
            foreach ($requestedStarts as $start) {
                $slot = $slotsByStart->get($start);
                if (! $slot || $slot['status'] !== 'available') {
                    throw ValidationException::withMessages([
                        'slots' => __('customer.bookings.slot_unavailable'),
                    ]);
                }
                $pickedSlots[] = $slot;
            }

            $booking = Booking::query()->create([
                'booking_code' => $this->generateUniqueCode(),
                'user_id' => $request->user()->id,
                'court_id' => $lockedCourt->id,
                'booking_date' => $bookingDate,
                'total_price' => count($pickedSlots) * (int) $lockedCourt->price_per_hour,
                'status' => BookingStatus::Pending,
                'expires_at' => now()->addMinutes(15),
            ]);

            foreach ($pickedSlots as $slot) {
                BookingSlot::query()->create([
                    'booking_id' => $booking->id,
                    'court_id' => $lockedCourt->id,
                    'booking_date' => $bookingDate,
                    'start_time' => $slot['start'].':00',
                    'end_time' => $slot['end'].':00',
                    'price' => (int) $lockedCourt->price_per_hour,
                ]);
            }

            return $booking;
        });

        return redirect()->route('customer.checkout.show', $booking);
    }

    public function show(Request $request, Booking $booking, MidtransService $midtrans): View|RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($request->has('transaction_status')) {
            $booking->loadMissing('latestPayment');
            $payment = $booking->latestPayment;

            if ($booking->status === BookingStatus::Pending && $payment?->gateway_reference && $midtrans->isConfigured()) {
                $statusPayload = $midtrans->fetchTransactionStatus($payment->gateway_reference);
                if ($statusPayload) {
                    $midtrans->applyNotification($statusPayload);
                    $booking->refresh();
                }
            }

            $booking->expireIfOverdue();

            if ($booking->status === BookingStatus::Paid) {
                return redirect()
                    ->route('customer.bookings.show', $booking)
                    ->with('success', __('customer.detail.paid_title'));
            }

            if ($booking->status === BookingStatus::Expired) {
                return redirect()
                    ->route('customer.bookings.show', $booking)
                    ->with('warning', __('customer.bookings.expired_notice'));
            }

            return redirect()->route('customer.bookings.show', $booking);
        }

        $booking->expireIfOverdue();

        $booking->load([
            'court.venue.sportCategory',
            'court.venue.vendor',
            'slots' => fn ($q) => $q->orderBy('start_time'),
            'latestPayment',
            'review',
        ]);

        return view('customer.bookings.show', [
            'booking' => $booking,
        ]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== BookingStatus::Pending) {
            return back()->with('error', __('customer.bookings.cannot_cancel'));
        }

        DB::transaction(function () use ($booking): void {
            $booking->update(['status' => BookingStatus::Cancelled]);
            $booking->payments()
                ->where('payment_status', 'pending')
                ->update(['payment_status' => 'cancel']);
        });

        return redirect()
            ->route('customer.bookings.show', $booking)
            ->with('success', __('customer.bookings.cancelled_success'));
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = 'MOVO-'.strtoupper(Str::random(6));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
