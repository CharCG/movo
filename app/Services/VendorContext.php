<?php

namespace App\Services;

use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Collection;

class VendorContext
{
    public const SESSION_KEY = 'vendor.active_venue_id';
    
    public function venuesFor(User $vendor): Collection
    {
        return $vendor->venues()->orderBy('id')->get();
    }

    public function activeVenue(User $vendor): ?Venue
    {
        $venues = $this->venuesFor($vendor);

        if ($venues->isEmpty()) {
            $this->forgetActiveVenue();

            return null;
        }

        $activeId = session()->get(self::SESSION_KEY);
        $matched = $activeId ? $venues->firstWhere('id', (int) $activeId) : null;

        if ($matched instanceof Venue) {
            return $matched;
        }

        /** @var Venue $first */
        $first = $venues->first();
        session()->put(self::SESSION_KEY, $first->id);

        return $first;
    }

    public function setActiveVenue(User $vendor, int $venueId): Venue
    {
        $venue = $vendor->venues()->findOrFail($venueId);
        session()->put(self::SESSION_KEY, $venue->id);

        return $venue;
    }

    public function forgetActiveVenue(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
