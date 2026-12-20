<?php

namespace App\Http\Controllers\Vendor;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Services\VendorContext;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request, VendorContext $context): View
    {
        $vendor = $request->user();
        $activeVenue = $context->activeVenue($vendor);

        $today = now()->startOfDay();
        $rawDate = trim((string) $request->query('date', ''));

        try {
            $selectedCarbon = $rawDate !== ''
                ? Carbon::createFromFormat('Y-m-d', $rawDate)->startOfDay()
                : $today->copy();
        } catch (\Throwable) {
            $selectedCarbon = $today->copy();
        }

        $selectedDate = $selectedCarbon->toDateString();

        $days = collect(range(-2, 4))->map(function (int $offset) use ($today): array {
            $day = $today->copy()->addDays($offset);

            return [
                'value' => $day->toDateString(),
                'day' => $day->copy()->locale(app()->getLocale())->isoFormat('ddd'),
                'date' => $day->format('d'),
                'is_today' => $offset === 0,
            ];
        })->all();

        $courts = collect();
        $hours = [];
        $slotMatrix = [];

        if ($activeVenue) {
            Booking::query()
                ->whereHas('court', fn ($q) => $q->where('venue_id', $activeVenue->id))
                ->where('status', BookingStatus::Pending->value)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->update(['status' => BookingStatus::Expired->value]);

            $courts = $activeVenue->courts()->orderBy('id')->get();

            $cursor = Carbon::parse("{$selectedDate} {$activeVenue->open_time}");
            $closeAt = Carbon::parse("{$selectedDate} {$activeVenue->close_time}");

            while ($cursor->copy()->addHour()->lte($closeAt)) {
                $hours[] = $cursor->format('H:i');
                $cursor->addHour();
            }

            if ($courts->isNotEmpty() && ! empty($hours)) {
                $slots = BookingSlot::query()
                    ->whereIn('court_id', $courts->pluck('id'))
                    ->whereDate('booking_date', $selectedDate)
                    ->whereHas('booking', function (Builder $query): void {
                        $query->where('status', BookingStatus::Paid->value)
                            ->orWhere(function (Builder $pending): void {
                                $pending->where('status', BookingStatus::Pending->value)
                                    ->where(function (Builder $expiry): void {
                                        $expiry->whereNull('expires_at')
                                            ->orWhere('expires_at', '>', now());
                                    });
                            });
                    })
                    ->with(['booking.user'])
                    ->get();

                foreach ($slots as $slot) {
                    $hourKey = substr($slot->start_time, 0, 5);
                    $slotMatrix[$slot->court_id][$hourKey] = $slot->booking;
                }
            }
        }

        return view('vendor.schedule', [
            'activeVenue' => $activeVenue,
            'selectedDate' => $selectedDate,
            'days' => $days,
            'courts' => $courts,
            'hours' => $hours,
            'slotMatrix' => $slotMatrix,
        ]);
    }
}
