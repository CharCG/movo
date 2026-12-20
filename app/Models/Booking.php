<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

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

    public function timeRangeLabel(): string
    {
        $slots = ($this->relationLoaded('slots') ? $this->slots : $this->slots()->orderBy('start_time')->get())
            ->sortBy('start_time')
            ->values();

        if ($slots->isEmpty()) {
            return '';
        }

        for ($i = 1; $i < $slots->count(); $i++) {
            if (substr($slots[$i - 1]->end_time, 0, 5) !== substr($slots[$i]->start_time, 0, 5)) {
                return $slots->map(fn ($s) => substr($s->start_time, 0, 5).'–'.substr($s->end_time, 0, 5))->implode(', ');
            }
        }

        return substr($slots->first()->start_time, 0, 5).'–'.substr($slots->last()->end_time, 0, 5);
    }

    public function formattedDateLabel(): string
    {
        return $this->booking_date->isToday()
            ? __('nav.common.today')
            : $this->booking_date->copy()->locale(app()->getLocale())->isoFormat('ddd, D MMM');
    }

    public function coverUrl(): ?string
    {
        $rawCover = $this->court?->image ?: $this->court?->venue?->cover_image;
        if (! $rawCover) {
            return null;
        }

        return str_starts_with($rawCover, 'http')
            ? $rawCover
            : Storage::disk(config('filesystems.media_disk', 'public'))->url($rawCover);
    }

    public function expireIfOverdue(): bool
    {
        if ($this->status === BookingStatus::Pending && $this->expires_at?->isPast()) {
            $this->update(['status' => BookingStatus::Expired]);

            return true;
        }

        return false;
    }

    public static function expireOverdue(?int $userId = null, ?int $courtId = null): void
    {
        static::query()
            ->when($userId !== null, fn (Builder $q) => $q->where('user_id', $userId))
            ->when($courtId !== null, fn (Builder $q) => $q->where('court_id', $courtId))
            ->where('status', BookingStatus::Pending->value)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->update(['status' => BookingStatus::Expired->value]);
    }
}
