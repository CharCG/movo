<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Venue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        Booking::expireOverdue();

        $venuesCount = Venue::query()->count();
        $activeVenuesCount = Venue::query()->where('is_active', true)->count();

        $usersCount = User::query()->count();
        $customersCount = User::query()->where('role', UserRole::Customer->value)->count();
        $vendorsCount = User::query()->where('role', UserRole::Vendor->value)->count();
        $adminsCount = User::query()->where('role', UserRole::Admin->value)->count();
        $adminsCount = User::query()->where('role', UserRole::Admin->value)->count();

        $transactionsCount = Booking::query()->count();
        $paidTotal = (int) Booking::query()
            ->where('status', BookingStatus::Paid->value)
            ->sum('total_price');

        $recentTransactions = Booking::query()
            ->with([
                'user',
                'court.venue',
                'slots' => fn ($q) => $q->orderBy('start_time'),
            ])
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'venuesCount' => $venuesCount,
            'activeVenuesCount' => $activeVenuesCount,
            'usersCount' => $usersCount,
            'customersCount' => $customersCount,
            'vendorsCount' => $vendorsCount,
            'adminsCount' => $adminsCount,
            'adminsCount' => $adminsCount,
            'transactionsCount' => $transactionsCount,
            'paidTotal' => $paidTotal,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
