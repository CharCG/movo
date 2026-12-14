<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\BookingSlot;
use App\Models\Court;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class SlotAvailabilityService
{
    /**
     * Build 1-hour time slots for a court on a given date.
     *
     * @return list<array{start: string, end: string, status: string, price: int}>
     */
    public function forCourtOnDate(Court $court, string $date): array
    {
        $court->loadMissing('venue');
        $venue = $court->venue;

        $targetDate = Carbon::parse($date)->toDateString();
        $cursor = Carbon::parse("{$targetDate} {$venue->open_time}");
        $closeAt = Carbon::parse("{$targetDate} {$venue->close_time}");

        if ($closeAt->lte($cursor)) {
            return [];
        }

        $reservedStarts = BookingSlot::query()
            ->where('court_id', $court->id)
            ->whereDate('booking_date', $targetDate)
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
            ->pluck('start_time')
            ->map(static fn (string $time): string => substr($time, 0, 5))
            ->flip();

        $now = now();
        $slots = [];

        while ($cursor->copy()->addHour()->lte($closeAt)) {
            $slotEnd = $cursor->copy()->addHour();
            $startLabel = $cursor->format('H:i');

            $status = match (true) {
                $reservedStarts->has($startLabel) => 'booked',
                $cursor->lte($now) => 'past',
                default => 'available',
            };

            $slots[] = [
                'start' => $startLabel,
                'end' => $slotEnd->format('H:i'),
                'status' => $status,
                'price' => $court->price_per_hour,
            ];

            $cursor = $slotEnd;
        }

        return $slots;
    }
}
