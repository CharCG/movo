<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function store(Request $request): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function show(Booking $booking): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
