@props([
    'venue' => null,
    'href' => null,
    'name' => null,
    'city' => null,
    'sportName' => null,
    'sportIcon' => null,
    'openTime' => null,
    'closeTime' => null,
    'startingPrice' => null,
    'rating' => null,
    'reviewCount' => null,
    'coverImage' => null,
])

@php
    use Illuminate\Support\Facades\Storage;

    $resolvedHref = $href ?? ($venue?->slug ? route('venues.show', $venue) : '#');
    $resolvedName = $name ?? $venue?->name ?? __('nav.common.venue_fallback');
    $resolvedCity = $city ?? $venue?->city;
    $resolvedSportName = $sportName ?? $venue?->sportCategory?->name;
    $resolvedSportIcon = $sportIcon ?? $venue?->sportCategory?->icon;

    $formatTime = static fn (?string $time): ?string => $time ? substr($time, 0, 5) : null;
    $resolvedOpen = $formatTime($openTime ?? $venue?->open_time);
    $resolvedClose = $formatTime($closeTime ?? $venue?->close_time);

    $resolvedPrice = $startingPrice ?? $venue?->courts_min_price_per_hour;
    $resolvedRating = $rating ?? $venue?->reviews_avg_rating;
    $resolvedReviewCount = (int) ($reviewCount ?? $venue?->reviews_count ?? 0);

    $resolvedCoverUrl = $coverImage !== null
        ? (str_starts_with($coverImage, 'http')
            ? $coverImage
            : (str_starts_with($coverImage, 'images/')
                ? asset($coverImage)
                : Storage::disk(config('filesystems.media_disk', 'public'))->url($coverImage)))
        : $venue?->coverUrl();
@endphp

<a
    href="{{ $resolvedHref }}"
    {{ $attributes->merge([
        'class' => 'group flex flex-col bg-canvas border border-border hover:border-ink overflow-hidden transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
    ]) }}
>
    <div class="relative aspect-[3/2] w-full bg-surface overflow-hidden border-b border-border">
        @if ($resolvedCoverUrl)
            <img
                src="{{ $resolvedCoverUrl }}"
                alt="{{ $resolvedName }}"
                loading="lazy"
                class="w-full h-full object-cover"
            />
        @else
            <div class="w-full h-full flex items-center justify-center text-muted">
                <x-icons.sport :icon="$resolvedSportIcon" class="w-6 h-6 opacity-50" />
            </div>
        @endif

        @if ($resolvedSportName)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 bg-canvas text-caption text-ink">
                <x-icons.sport :icon="$resolvedSportIcon" class="w-3.5 h-3.5 text-muted" />
                <span>{{ $resolvedSportName }}</span>
            </span>
        @endif

        <span class="absolute top-3 right-3 inline-flex items-center gap-1 px-3 py-1 bg-ink text-canvas text-caption tabular-nums">
            @if (! is_null($resolvedRating) && (float) $resolvedRating > 0)
                <x-icons.star class="w-3 h-3" />
                <span>{{ number_format((float) $resolvedRating, 1) }}</span>
                @if ($resolvedReviewCount > 0)
                    <span class="text-canvas/75">({{ $resolvedReviewCount }})</span>
                @endif
            @else
                <span>{{ __('nav.common.new') }}</span>
            @endif
        </span>
    </div>

    <div class="flex flex-col flex-1 divide-y divide-border">
        <div class="px-5 py-4">
            <h3 class="text-heading-3 text-ink truncate group-hover:text-accent transition-colors duration-150">
                {{ $resolvedName }}
            </h3>
        </div>

        @if ($resolvedCity || ($resolvedOpen && $resolvedClose))
            <div class="grid {{ $resolvedCity && $resolvedOpen && $resolvedClose ? 'grid-cols-2 divide-x divide-border' : 'grid-cols-1' }} text-body-s text-muted tabular-nums">
                @if ($resolvedCity)
                    <div class="px-5 py-3 flex items-center gap-1.5 min-w-0">
                        <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                        <span class="truncate">{{ $resolvedCity }}</span>
                    </div>
                @endif

                @if ($resolvedOpen && $resolvedClose)
                    <div class="px-5 py-3 flex items-center gap-1.5 min-w-0">
                        <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                        <span class="truncate">{{ $resolvedOpen }}–{{ $resolvedClose }}</span>
                    </div>
                @endif
            </div>
        @endif

        @if (! is_null($resolvedPrice))
            <div class="mt-auto px-5 py-4 flex items-baseline gap-1.5 tabular-nums">
                <span class="text-caption text-muted">{{ __('nav.common.from') }}</span>
                <span class="text-heading-3 text-ink">
                    Rp{{ number_format((int) $resolvedPrice, 0, ',', '.') }}
                </span>
                <span class="text-body-s text-muted">{{ __('nav.common.per_hour_slash') }}</span>
            </div>
        @endif
    </div>
</a>
