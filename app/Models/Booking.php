<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $attributes = [
        'status' => BookingStatus::Pending->value,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'booking_code',
        'user_id',
        'court_id',
        'booking_date',
        'total_price',
        'status',
        'expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'total_price' => 'integer',
            'status' => BookingStatus::class,
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function slots(): HasMany
    {
        return $this->hasMany(BookingSlot::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function isReviewable(): bool
    {
        if ($this->status !== BookingStatus::Paid) {
            return false;
        }

        $hasReview = $this->relationLoaded('review')
            ? $this->review !== null
            : $this->review()->exists();

        if ($hasReview) {
            return false;
        }

        $latestSlot = $this->relationLoaded('slots')
            ? $this->slots->sortByDesc('end_time')->first()
            : $this->slots()->orderByDesc('booking_date')->orderByDesc('end_time')->first();

        if (! $latestSlot) {
            return false;
        }

        $endAt = Carbon::parse($latestSlot->booking_date->toDateString().' '.$latestSlot->end_time);

        return $endAt->lt(now());
    }
}
