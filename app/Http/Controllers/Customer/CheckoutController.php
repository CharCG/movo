<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Booking $booking): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function pay(Request $request, Booking $booking): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
