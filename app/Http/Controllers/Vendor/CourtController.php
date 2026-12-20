<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourtController extends Controller
{
    public function index(Request $request, Venue $venue): RedirectResponse
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        return redirect()->route('vendor.venues.show', $venue);
    }

    public function create(Request $request, Venue $venue): View
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        return view('vendor.courts.create', [
            'venue' => $venue,
        ]);
    }

    public function store(Request $request, Venue $venue): RedirectResponse
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        $validated = $this->validateCourt($request);

        $venue->courts()->create([
            'name' => trim($validated['name']),
            'surface_type' => isset($validated['surface_type']) && trim($validated['surface_type']) !== ''
                ? trim($validated['surface_type'])
                : null,
            'price_per_hour' => (int) $validated['price_per_hour'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('vendor.venues.show', $venue)
            ->with('success', __('vendor.courts.created'));
    }

    public function edit(Request $request, Venue $venue, Court $court): View
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        return view('vendor.courts.edit', [
            'venue' => $venue,
            'court' => $court,
        ]);
    }

    public function update(Request $request, Venue $venue, Court $court): RedirectResponse
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        $validated = $this->validateCourt($request);

        $court->update([
            'name' => trim($validated['name']),
            'surface_type' => isset($validated['surface_type']) && trim($validated['surface_type']) !== ''
                ? trim($validated['surface_type'])
                : null,
            'price_per_hour' => (int) $validated['price_per_hour'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('vendor.venues.show', $venue)
            ->with('success', __('vendor.courts.updated'));
    }

    public function destroy(Request $request, Venue $venue, Court $court): RedirectResponse
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        if ($court->bookings()->exists()) {
            return back()->with('error', __('vendor.courts.delete_blocked'));
        }

        $court->delete();

        return redirect()
            ->route('vendor.venues.show', $venue)
            ->with('success', __('vendor.courts.deleted'));
    }
    
    private function validateCourt(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'surface_type' => ['nullable', 'string', 'max:100'],
            'price_per_hour' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
