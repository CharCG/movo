@props([
    'venue',
    'isManaging' => false,
    'showManagingBadge' => false,
])

@php
    $sportName = $venue->sportCategory?->name;
    $sportIcon = $venue->sportCategory?->icon;
    $coverUrl = $venue->coverUrl();
    $openLabel = substr($venue->open_time, 0, 5);
    $closeLabel = substr($venue->close_time, 0, 5);
    $courtsCount = (int) ($venue->courts_count ?? 0);
    $minPrice = $venue->courts_min_price_per_hour;
    $venueAddress = $venue->fullAddress();
@endphp

<a
    href="{{ route('vendor.venues.show', $venue) }}"
    {{ $attributes->merge([
        'class' => 'group flex flex-col md:flex-row bg-canvas border border-border hover:border-ink overflow-hidden transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
    ]) }}
>
    <div class="relative w-full md:w-56 h-44 md:h-auto bg-surface border-b md:border-b-0 md:border-r border-border overflow-hidden shrink-0">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="{{ $venue->name }}" loading="lazy" class="w-full h-full md:absolute md:inset-0 object-cover" />
        @else
            <div class="w-full h-full md:absolute md:inset-0 flex items-center justify-center text-muted">
                <x-icons.sport :icon="$sportIcon" class="w-6 h-6 opacity-50" />
            </div>
        @endif

        @if ($sportName)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 bg-canvas text-caption text-ink">
                <x-icons.sport :icon="$sportIcon" class="w-3 h-3 text-muted" />
                <span>{{ $sportName }}</span>
            </span>
        @endif
    </div>

    <div class="flex-1 min-w-0 flex flex-col divide-y divide-border">
        {{-- Row 1: Venue Name & Managing Badge --}}
        <div class="px-5 py-4 flex items-center gap-3 min-w-0">
            <p class="text-heading-3 text-ink truncate group-hover:text-accent transition-colors duration-150">
                {{ $venue->name }}
            </p>
            @if ($isManaging && $showManagingBadge)
                <x-ui.badge tone="brand" class="shrink-0">{{ __('vendor.venues.managing') }}</x-ui.badge>
            @endif
        </div>

        {{-- Row 2: Full Address & Operating Hours --}}
        <div class="flex-1 grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_auto] divide-y sm:divide-y-0 sm:divide-x divide-border text-body-s text-muted">
            <div class="px-5 py-3 flex items-center gap-1.5 min-w-0">
                <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                <span class="truncate">{{ $venueAddress ?: '—' }}</span>
            </div>

            <div class="px-5 py-3 flex items-center gap-1.5 whitespace-nowrap tabular-nums">
                <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                <span>{{ $openLabel }}–{{ $closeLabel }}</span>
            </div>
        </div>
    </div>

    <div class="px-5 py-4 md:w-60 lg:w-64 shrink-0 border-t md:border-t-0 md:border-l border-border flex items-center justify-between gap-4">
        <div class="flex-1 flex md:flex-col items-center md:items-end justify-between md:justify-center gap-1.5 min-w-0 tabular-nums">
            @if (! is_null($minPrice))
                <span class="inline-flex items-baseline gap-1 whitespace-nowrap">
                    <span class="text-caption text-muted">{{ __('nav.common.from') }}</span>
                    <span class="text-heading-3 text-ink">Rp{{ number_format((int) $minPrice, 0, ',', '.') }}</span>
                    <span class="text-body-s text-muted">{{ __('nav.common.per_hour_slash') }}</span>
                </span>
            @endif
            <span class="text-body-s text-muted">
                {{ __('vendor.venues.courts_count', ['count' => $courtsCount]) }}
            </span>
        </div>

        <x-icons.chevron-right class="hidden md:block w-4 h-4 text-muted group-hover:text-ink transition-colors duration-150 shrink-0" />
    </div>
</a>
