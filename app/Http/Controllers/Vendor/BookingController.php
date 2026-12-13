<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function show(Booking $booking): View
    {
        abort(501, 'Not implemented yet.');
    }
}
