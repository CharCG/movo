<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->loadMissing(['court', 'slots', 'review']);

        if (! $booking->isReviewable()) {
            return back()->with('error', __('customer.review.not_reviewable'));
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::query()->create([
            'booking_id' => $booking->id,
            'user_id' => $request->user()->id,
            'venue_id' => $booking->court->venue_id,
            'rating' => (int) $validated['rating'],
            'comment' => isset($validated['comment']) && trim($validated['comment']) !== ''
                ? trim($validated['comment'])
                : null,
        ]);

        return redirect()
            ->route('customer.bookings.show', $booking)
            ->with('success', __('customer.review.created_success'));
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update([
            'rating' => (int) $validated['rating'],
            'comment' => isset($validated['comment']) && trim($validated['comment']) !== ''
                ? trim($validated['comment'])
                : null,
        ]);

        return back()->with('success', __('customer.review.updated_success'));
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $review->delete();

        return back()->with('success', __('customer.review.deleted_success'));
    }
}
