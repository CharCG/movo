<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Venue extends Model
{
    protected $attributes = [
        'is_active' => true,
    ];
    
    protected $fillable = [
        'vendor_id',
        'sport_category_id',
        'name',
        'slug',
        'city',
        'address',
        'description',
        'open_time',
        'close_time',
        'cover_image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function sportCategory(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class);
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    #[Scope]
    protected function publiclyVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereHas('courts', fn (Builder $courtQuery) => $courtQuery->where('is_active', true));
    }

    public function fullAddress(): string
    {
        $address = (string) ($this->address ?? '');
        $city = (string) ($this->city ?? '');

        if ($city !== '' && ! str_contains(mb_strtolower($address), mb_strtolower($city))) {
            return trim("{$address}, {$city}", ', ');
        }

        return $address !== '' ? $address : $city;
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        if (str_starts_with($this->cover_image, 'http')) {
            return $this->cover_image;
        }

        if (str_starts_with($this->cover_image, 'images/')) {
            return asset($this->cover_image);
        }

        return Storage::disk(config('filesystems.media_disk', 'public'))->url($this->cover_image);
    }
}
