<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\VendorContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActiveVenueController extends Controller
{
    public function __invoke(Request $request, VendorContext $context): RedirectResponse
    {
        $validated = $request->validate([
            'venue_id' => ['required', 'integer'],
        ]);

        $venue = $context->setActiveVenue($request->user(), (int) $validated['venue_id']);

        return redirect()
            ->back(fallback: route('vendor.dashboard'))
            ->with('success', __('vendor.dashboard.switched_venue', ['name' => $venue->name]));
    }
}
