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
    public function index(Venue $venue): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function create(Venue $venue): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function store(Request $request, Venue $venue): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function edit(Venue $venue, Court $court): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function update(Request $request, Venue $venue, Court $court): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function destroy(Venue $venue, Court $court): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
