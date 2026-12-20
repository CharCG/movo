<?php

namespace App\Http\Controllers\Vendor;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\VendorContext;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request, VendorContext $context): View
    {
        $vendor = $request->user();
        $activeVenue = $context->activeVenue($vendor);

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $date = trim((string) $request->query('date', ''));

        $validStatus = BookingStatus::tryFrom($status);
        $validDate = null;

        if ($date !== '') {
            try {
                $parsed = Carbon::createFromFormat('Y-m-d', $date);
                if ($parsed && $parsed->format('Y-m-d') === $date) {
                    $validDate = $date;
                }
            } catch (\Throwable) {
                $validDate = null;
            }
        }

        if ($activeVenue) {
            Booking::query()
                ->whereHas('court', fn ($q) => $q->where('venue_id', $activeVenue->id))
                ->where('status', BookingStatus::Pending->value)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->update(['status' => BookingStatus::Expired->value]);

            $query = Booking::query()
                ->whereHas('court', fn ($q) => $q->where('venue_id', $activeVenue->id))
                ->with([
                    'user',
                    'court.venue',
                    'slots' => fn ($q) => $q->orderBy('start_time'),
                ]);

            if ($search !== '') {
                $needle = '%'.Str::lower($search).'%';
                $query->where(function (Builder $q) use ($needle): void {
                    $q->whereRaw('LOWER(booking_code) LIKE ?', [$needle])
                        ->orWhereHas('user', function (Builder $userQuery) use ($needle): void {
                            $userQuery->whereRaw('LOWER(name) LIKE ?', [$needle])
                                ->orWhereRaw('LOWER(COALESCE(phone, \'\')) LIKE ?', [$needle]);
                        });
                });
            }

            if ($validStatus !== null) {
                $query->where('status', $validStatus->value);
            }

            if ($validDate !== null) {
                $query->whereDate('booking_date', $validDate);
            }

            $bookings = $query
                ->orderByDesc('booking_date')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString();
        } else {
            $bookings = new LengthAwarePaginator([], 0, 15);
        }

        return view('vendor.bookings.index', [
            'activeVenue' => $activeVenue,
            'bookings' => $bookings,
            'filters' => [
                'q' => $search,
                'status' => $validStatus?->value ?? '',
                'date' => $validDate ?? '',
            ],
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function show(Request $request, Booking $booking): View
    {
        $booking->load([
            'user',
            'court.venue.sportCategory',
            'slots' => fn ($q) => $q->orderBy('start_time'),
            'latestPayment',
            'review.user',
        ]);

        abort_unless($booking->court?->venue?->vendor_id === $request->user()->id, 403);

        $booking->expireIfOverdue();

        return view('vendor.bookings.show', [
            'booking' => $booking,
        ]);
    }
}
