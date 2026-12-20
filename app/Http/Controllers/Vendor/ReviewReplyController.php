<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\VendorContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ReviewReplyController extends Controller
{
    public function index(Request $request, VendorContext $context): View
    {
        $vendor = $request->user();
        $activeVenue = $context->activeVenue($vendor);

        $reviewsCount = 0;
        $avgRating = null;
        $needsReplyCount = 0;

        if ($activeVenue) {
            $baseQuery = Review::query()->where('venue_id', $activeVenue->id);

            $reviewsCount = (clone $baseQuery)->count();
            $avgRating = $reviewsCount > 0 ? (float) (clone $baseQuery)->avg('rating') : null;
            $needsReplyCount = (clone $baseQuery)
                ->where(fn ($q) => $q->whereNull('vendor_reply')->orWhere('vendor_reply', ''))
                ->count();

            $reviews = (clone $baseQuery)
                ->with(['user', 'booking'])
                ->latest('id')
                ->paginate(10)
                ->withQueryString();
        } else {
            $reviews = new LengthAwarePaginator([], 0, 10);
        }

        return view('vendor.reviews.index', [
            'activeVenue' => $activeVenue,
            'reviews' => $reviews,
            'reviewsCount' => $reviewsCount,
            'avgRating' => $avgRating,
            'needsReplyCount' => $needsReplyCount,
        ]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $review->loadMissing('venue');
        abort_unless($review->venue?->vendor_id === $request->user()->id, 403);

        $validated = $request->validate([
            'vendor_reply' => ['required', 'string', 'max:1000'],
        ]);

        $review->update([
            'vendor_reply' => trim($validated['vendor_reply']),
        ]);

        return back()->with('success', __('vendor.reviews.reply_saved'));
    }
}
