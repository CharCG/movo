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
    $resolvedName = $name ?? $venue?->name ?? 'Sports Venue';
    $resolvedCity = $city ?? $venue?->city;
    $resolvedSportName = $sportName ?? $venue?->sportCategory?->name;
    $resolvedSportIcon = $sportIcon ?? $venue?->sportCategory?->icon ?? $resolvedSportName;

    $formatTime = static fn (?string $time): ?string => $time ? substr($time, 0, 5) : null;
    $resolvedOpen = $formatTime($openTime ?? $venue?->open_time);
    $resolvedClose = $formatTime($closeTime ?? $venue?->close_time);

    $resolvedPrice = $startingPrice ?? $venue?->courts_min_price_per_hour;
    $resolvedRating = $rating ?? $venue?->reviews_avg_rating;
    $resolvedReviewCount = (int) ($reviewCount ?? $venue?->reviews_count ?? 0);

    $rawCover = $coverImage ?? $venue?->cover_image;
    $resolvedCoverUrl = $rawCover
        ? (str_starts_with($rawCover, 'http') ? $rawCover : Storage::disk(config('filesystems.media_disk', 'public'))->url($rawCover))
        : null;
@endphp

<a
    href="{{ $resolvedHref }}"
    {{ $attributes->merge([
        'class' => 'group flex flex-col bg-canvas border border-subtle hover:border-selected rounded-lg overflow-hidden transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring',
    ]) }}
>
    <div class="relative aspect-[3/2] w-full bg-muted overflow-hidden">
        @if ($resolvedCoverUrl)
            <img
                src="{{ $resolvedCoverUrl }}"
                alt="{{ $resolvedName }}"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
            />
        @else
            <div class="w-full h-full flex items-center justify-center text-secondary">
                <x-icons.sport :icon="$resolvedSportIcon" class="text-2xl opacity-50" />
            </div>
        @endif

        @if ($resolvedSportName)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 pl-2.5 pr-3 py-1.5 rounded-full bg-canvas/95 text-caption text-primary">
                <x-icons.sport :icon="$resolvedSportIcon" class="text-[11px] text-brand" />
                <span>{{ $resolvedSportName }}</span>
            </span>
        @endif
    </div>

    <div class="p-5 flex flex-col gap-3 flex-1">
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-display text-heading-3 text-primary truncate group-hover:text-brand transition-colors">
                {{ $resolvedName }}
            </h3>

            <span class="inline-flex items-center gap-1 shrink-0 text-body-s-medium text-primary">
                <x-icons.star class="w-3.5 h-3.5 text-warning" />
                @if (! is_null($resolvedRating) && (float) $resolvedRating > 0)
                    <span>{{ number_format((float) $resolvedRating, 1) }}</span>
                    @if ($resolvedReviewCount > 0)
                        <span class="text-secondary font-normal">({{ $resolvedReviewCount }})</span>
                    @endif
                @else
                    <span class="text-secondary font-normal">New</span>
                @endif
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-body-s text-secondary">
            @if ($resolvedCity)
                <span class="inline-flex items-center gap-1.5">
                    <x-icons.location-dot class="w-4 h-4 shrink-0" />
                    <span class="truncate">{{ $resolvedCity }}</span>
                </span>
            @endif

            @if ($resolvedOpen && $resolvedClose)
                <span class="inline-flex items-center gap-1.5">
                    <x-icons.clock class="w-4 h-4 shrink-0" />
                    <span>{{ $resolvedOpen }}–{{ $resolvedClose }}</span>
                </span>
            @endif
        </div>

        @if (! is_null($resolvedPrice))
            <div class="mt-auto pt-1 flex items-baseline gap-1.5">
                <span class="text-caption text-secondary">From</span>
                <span class="font-display text-heading-3 text-primary">
                    Rp{{ number_format((int) $resolvedPrice, 0, ',', '.') }}
                </span>
                <span class="text-body-s text-secondary">/ hour</span>
            </div>
        @endif
    </div>
</a>
