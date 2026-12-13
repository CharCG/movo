<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class TransactionController extends Controller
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
