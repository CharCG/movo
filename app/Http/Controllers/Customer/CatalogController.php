<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function show(Venue $venue): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function slots(Request $request, Venue $venue, Court $court): JsonResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
