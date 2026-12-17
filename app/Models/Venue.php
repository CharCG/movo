<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @var list<string>
     */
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

    /**
     * @return array<string, string>
     */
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
}
