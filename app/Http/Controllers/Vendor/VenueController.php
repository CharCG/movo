<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use App\Models\Venue;
use App\Services\VendorContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(Request $request, VendorContext $context): View
    {
        $vendor = $request->user();
        $activeVenue = $context->activeVenue($vendor);

        $venues = $vendor->venues()
            ->with('sportCategory')
            ->withCount('courts')
            ->withMin('courts', 'price_per_hour')
            ->orderBy('id')
            ->get();

        return view('vendor.venues.index', [
            'venues' => $venues,
            'activeVenue' => $activeVenue,
        ]);
    }

    public function create(): View
    {
        return view('vendor.venues.create', [
            'sportCategories' => SportCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, VendorContext $context): RedirectResponse
    {
        $validated = $this->validateVenue($request);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('venues', $this->mediaDisk());
        }

        $venue = Venue::query()->create([
            'vendor_id' => $request->user()->id,
            'sport_category_id' => (int) $validated['sport_category_id'],
            'name' => trim($validated['name']),
            'slug' => $this->generateUniqueSlug($validated['name']),
            'city' => trim($validated['city']),
            'address' => trim($validated['address']),
            'description' => isset($validated['description']) && trim($validated['description']) !== ''
                ? trim($validated['description'])
                : null,
            'open_time' => $validated['open_time'].':00',
            'close_time' => $validated['close_time'].':00',
            'cover_image' => $coverPath,
        ]);

        $context->setActiveVenue($request->user(), $venue->id);

        return redirect()
            ->route('vendor.venues.show', $venue)
            ->with('success', __('vendor.venues.created'));
    }

    public function show(Request $request, Venue $venue): View
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        $venue->load([
            'sportCategory',
            'courts' => fn ($q) => $q->orderBy('id'),
        ]);

        return view('vendor.venues.show', [
            'venue' => $venue,
        ]);
    }

    public function edit(Request $request, Venue $venue): View
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        return view('vendor.venues.edit', [
            'venue' => $venue,
            'sportCategories' => SportCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        $validated = $this->validateVenue($request);

        $coverPath = $venue->cover_image;
        if ($request->hasFile('cover_image')) {
            $newPath = $request->file('cover_image')->store('venues', $this->mediaDisk());
            $this->deleteLocalMedia($venue->cover_image);
            $coverPath = $newPath;
        }

        $venue->update([
            'sport_category_id' => (int) $validated['sport_category_id'],
            'name' => trim($validated['name']),
            'city' => trim($validated['city']),
            'address' => trim($validated['address']),
            'description' => isset($validated['description']) && trim($validated['description']) !== ''
                ? trim($validated['description'])
                : null,
            'open_time' => $validated['open_time'].':00',
            'close_time' => $validated['close_time'].':00',
            'cover_image' => $coverPath,
        ]);

        return redirect()
            ->route('vendor.venues.show', $venue)
            ->with('success', __('vendor.venues.updated'));
    }

    public function destroy(Request $request, Venue $venue, VendorContext $context): RedirectResponse
    {
        abort_unless($venue->vendor_id === $request->user()->id, 403);

        if ($venue->courts()->whereHas('bookings')->exists()) {
            return back()->with('error', __('vendor.venues.delete_blocked'));
        }

        $this->deleteLocalMedia($venue->cover_image);
        $deletedId = $venue->id;
        $venue->delete();

        if ((int) session()->get(VendorContext::SESSION_KEY) === $deletedId) {
            $context->forgetActiveVenue();
        }

        return redirect()
            ->route('vendor.venues.index')
            ->with('success', __('vendor.venues.deleted'));
    }
    
    private function validateVenue(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sport_category_id' => ['required', 'integer', 'exists:sport_categories,id'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'venue';
        $slug = $base;
        $counter = 2;

        while (Venue::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    private function deleteLocalMedia(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http') || str_starts_with($path, 'images/')) {
            return;
        }

        Storage::disk($this->mediaDisk())->delete($path);
    }
}
