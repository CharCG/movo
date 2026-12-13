<?php

namespace App\Http\Controllers\Vendor;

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

    public function create(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function store(Request $request): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function show(Venue $venue): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function edit(Venue $venue): View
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
