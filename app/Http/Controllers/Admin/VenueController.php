<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function show(Venue $venue): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function destroy(Venue $venue): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
