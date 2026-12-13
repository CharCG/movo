<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayoutSettingController extends Controller
{
    public function edit(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function update(Request $request): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}

