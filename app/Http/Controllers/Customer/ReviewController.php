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
        abort(501, 'Not implemented yet.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
