<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewReplyController extends Controller
{
    public function index(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
