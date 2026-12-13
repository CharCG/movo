<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
