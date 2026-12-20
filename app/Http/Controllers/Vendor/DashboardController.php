<?php

namespace App\Http\Controllers\Vendor;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use App\Services\VendorContext;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, VendorContext $context): View
    {
        $vendor = $request->user();
        $venues = $context->venuesFor($vendor);
        $activeVenue = $context->activeVenue($vendor);

        $todayBookings = collect();
        $paidThisMonthTotal = 0;
        $paidThisMonthCount = 0;
        $reviewsCount = 0;
        $avgRating = null;
        $recentReviews = collect();

        if ($activeVenue) {
            $today = now()->toDateString();

            Booking::query()
                ->whereHas('court', fn ($q) => $q->where('venue_id', $activeVenue->id))
                ->where('status', BookingStatus::Pending->value)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->update(['status' => BookingStatus::Expired->value]);

            $todayBookings = Booking::query()
                ->whereHas('court', fn ($q) => $q->where('venue_id', $activeVenue->id))
                ->whereDate('booking_date', $today)
                ->whereIn('status', [BookingStatus::Paid->value, BookingStatus::Pending->value])
                ->with([
                    'user',
                    'court.venue',
                    'slots' => fn ($q) => $q->orderBy('start_time'),
                ])
                ->get()
                ->sortBy(fn (Booking $b) => ($b->slots->first()?->start_time ?? '99:99:99').'-'.str_pad((string) $b->id, 10, '0', STR_PAD_LEFT))
                ->values();

            $paidThisMonthQuery = Booking::query()
                ->whereHas('court', fn ($q) => $q->where('venue_id', $activeVenue->id))
                ->where('status', BookingStatus::Paid->value)
                ->whereBetween('booking_date', [
                    now()->startOfMonth()->toDateString(),
                    now()->endOfMonth()->toDateString(),
                ]);

            $paidThisMonthCount = (clone $paidThisMonthQuery)->count();
            $paidThisMonthTotal = (int) (clone $paidThisMonthQuery)->sum('total_price');

            $reviewsQuery = Review::query()->where('venue_id', $activeVenue->id);
            $reviewsCount = (clone $reviewsQuery)->count();
            $avgRating = $reviewsCount > 0 ? (float) (clone $reviewsQuery)->avg('rating') : null;
            $recentReviews = (clone $reviewsQuery)
                ->with(['user', 'booking'])
                ->latest('id')
                ->limit(3)
                ->get();
        }

        return view('vendor.dashboard', [
            'venues' => $venues,
            'activeVenue' => $activeVenue,
            'todayBookings' => $todayBookings,
            'paidThisMonthTotal' => $paidThisMonthTotal,
            'paidThisMonthCount' => $paidThisMonthCount,
            'reviewsCount' => $reviewsCount,
            'avgRating' => $avgRating,
            'recentReviews' => $recentReviews,
        ]);
    }
}
