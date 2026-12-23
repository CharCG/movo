<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        Booking::expireOverdue();

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $date = trim((string) $request->query('date', ''));

        $validStatus = BookingStatus::tryFrom($status);
        $validDate = null;

        if ($date !== '') {
            try {
                $parsed = Carbon::createFromFormat('Y-m-d', $date);
                if ($parsed && $parsed->format('Y-m-d') === $date) {
                    $validDate = $date;
                }
            } catch (\Throwable) {
                $validDate = null;
            }
        }

        $query = Booking::query()
            ->with([
                'user',
                'court.venue',
                'slots' => fn ($q) => $q->orderBy('start_time'),
            ]);

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';
            $query->where(function (Builder $q) use ($needle): void {
                $q->whereRaw('LOWER(booking_code) LIKE ?', [$needle])
                    ->orWhereHas('user', fn (Builder $u) => $u->whereRaw('LOWER(name) LIKE ?', [$needle]))
                    ->orWhereHas('court', function (Builder $c) use ($needle): void {
                        $c->whereRaw('LOWER(name) LIKE ?', [$needle])
                            ->orWhereHas('venue', fn (Builder $v) => $v->whereRaw('LOWER(name) LIKE ?', [$needle]));
                    });
            });
        }

        if ($validStatus !== null) {
            $query->where('status', $validStatus->value);
        }

        if ($validDate !== null) {
            $query->whereDate('booking_date', $validDate);
        }

        $transactions = $query
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.transactions.index', [
            'transactions' => $transactions,
            'filters' => [
                'q' => $search,
                'status' => $validStatus?->value ?? '',
                'date' => $validDate ?? '',
            ],
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->expireIfOverdue();

        $booking->load([
            'user',
            'court.venue.sportCategory',
            'slots' => fn ($q) => $q->orderBy('start_time'),
            'latestPayment',
            'review.user',
        ]);

        return view('admin.transactions.show', [
            'booking' => $booking,
        ]);
    }
}
