<?php

namespace App\Http\Controllers\Vendor;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\VendorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayoutSettingController extends Controller
{
    public function edit(Request $request): View
    {
        $vendor = $request->user();
        $profile = $vendor->vendorProfile;

        $paidQuery = Booking::query()
            ->whereHas('court.venue', fn ($q) => $q->where('vendor_id', $vendor->id))
            ->where('status', BookingStatus::Paid->value);

        $totalSettled = (int) (clone $paidQuery)->sum('total_price');
        $paidThisMonthTotal = (int) (clone $paidQuery)
            ->whereBetween('booking_date', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ])
            ->sum('total_price');

        return view('vendor.payouts.edit', [
            'profile' => $profile,
            'paidThisMonthTotal' => $paidThisMonthTotal,
            'totalSettled' => $totalSettled,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'bank_account_number' => ['required', 'string', 'max:50', 'regex:/^[0-9\-\s]+$/'],
            'bank_account_holder' => ['required', 'string', 'max:150'],
        ]);

        VendorProfile::query()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'bank_name' => trim($validated['bank_name']),
                'bank_account_number' => trim($validated['bank_account_number']),
                'bank_account_holder' => trim($validated['bank_account_holder']),
            ]
        );

        return back()->with('success', __('vendor.payouts.saved'));
    }
}
