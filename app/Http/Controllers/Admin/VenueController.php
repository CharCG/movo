<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $sport = trim((string) $request->query('sport', ''));

        $validStatus = in_array($status, ['active', 'inactive'], true) ? $status : '';

        $query = Venue::query()
            ->with(['vendor', 'sportCategory'])
            ->withCount('courts');

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';
            $query->where(function (Builder $q) use ($needle): void {
                $q->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(city) LIKE ?', [$needle])
                    ->orWhereHas('vendor', fn (Builder $v) => $v->whereRaw('LOWER(name) LIKE ?', [$needle]));
            });
        }

        if ($validStatus !== '') {
            $query->where('is_active', $validStatus === 'active');
        }

        if ($sport !== '') {
            $query->whereHas('sportCategory', fn (Builder $s) => $s->where('slug', $sport));
        }

        $venues = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $sportCategories = SportCategory::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view('admin.venues.index', [
            'venues' => $venues,
            'sportCategories' => $sportCategories,
            'filters' => [
                'q' => $search,
                'status' => $validStatus,
                'sport' => $sport,
            ],
        ]);
    }

    public function show(Venue $venue): View
    {
        $venue->load([
            'vendor',
            'sportCategory',
            'courts' => fn ($q) => $q->orderBy('id'),
        ]);

        return view('admin.venues.show', [
            'venue' => $venue,
        ]);
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $isActive = (bool) $validated['is_active'];
        $venue->update(['is_active' => $isActive]);

        $message = $isActive
            ? __('admin.venues.activated', ['name' => $venue->name])
            : __('admin.venues.deactivated', ['name' => $venue->name]);

        return back()->with('success', $message);
    }

    public function destroy(Venue $venue): RedirectResponse
    {
        if ($venue->courts()->whereHas('bookings')->exists()) {
            return back()->with('error', __('admin.venues.delete_blocked'));
        }

        if ($venue->cover_image && ! str_starts_with($venue->cover_image, 'http') && ! str_starts_with($venue->cover_image, 'images/')) {
            Storage::disk((string) config('filesystems.media_disk', 'public'))->delete($venue->cover_image);
        }

        $venue->delete();

        return redirect()
            ->route('admin.venues.index')
            ->with('success', __('admin.venues.deleted'));
    }
}
