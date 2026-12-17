@props([
    'booking',
])

@php
    use App\Enums\BookingStatus;

    $court = $booking->court;
    $venue = $court?->venue;
    $sportName = $venue?->sportCategory?->name;
    $sportIcon = $venue?->sportCategory?->icon;
    $coverUrl = $booking->coverUrl();

    $isPendingActive = $booking->status === BookingStatus::Pending
        && ($booking->expires_at === null || $booking->expires_at->isFuture());

    $href = $isPendingActive
        ? route('customer.checkout.show', $booking)
        : route('customer.bookings.show', $booking);

    $dateLabel = $booking->formattedDateLabel();
    $timeSummary = $booking->timeRangeLabel();
    $venueAddress = $venue?->fullAddress();
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'group flex flex-col md:flex-row bg-canvas border border-border hover:border-ink overflow-hidden transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
    ]) }}
>
    <div class="relative w-full md:w-56 h-44 md:h-auto bg-surface border-b md:border-b-0 md:border-r border-border overflow-hidden shrink-0">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="{{ $venue?->name ?? $court?->name }}" loading="lazy" class="w-full h-full md:absolute md:inset-0 object-cover" />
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
        {{-- Row 1: Booking Code, Court & Venue --}}
        <div class="px-5 py-4">
            <p class="text-caption text-muted font-mono tabular-nums">
                {{ $booking->booking_code }}
            </p>
            <p class="text-heading-3 text-ink truncate group-hover:text-accent transition-colors duration-150 mt-0.5">
                {{ $court?->name }}
            </p>
            @if ($venue?->name)
                <p class="text-body-s text-muted truncate">{{ $venue->name }}</p>
            @endif
        </div>

        {{-- Row 2: Location --}}
        @if ($venueAddress)
            <div class="px-5 py-3 flex items-center gap-1.5 text-body-s text-muted min-w-0">
                <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                <span class="truncate">{{ $venueAddress }}</span>
            </div>
        @endif

        {{-- Row 3: Date & Time --}}
        <div class="flex-1 grid {{ $timeSummary !== '' ? 'grid-cols-2 divide-x divide-border' : 'grid-cols-1' }} text-body-s text-ink tabular-nums">
            <div class="px-5 py-3 flex items-center gap-1.5 min-w-0">
                <x-icons.calendar class="w-3.5 h-3.5 text-muted shrink-0" />
                <span class="truncate">{{ $dateLabel }}</span>
            </div>

            @if ($timeSummary !== '')
                <div class="px-5 py-3 flex items-center gap-1.5 min-w-0">
                    <x-icons.clock class="w-3.5 h-3.5 text-muted shrink-0" />
                    <span class="truncate">{{ $timeSummary }}</span>
                </div>
            @endif
        </div>
    </div>

    <div class="px-5 py-4 md:w-60 lg:w-64 shrink-0 border-t md:border-t-0 md:border-l border-border flex items-center justify-between gap-4">
        <div class="flex-1 flex md:flex-col items-center md:items-end justify-between md:justify-center gap-2 min-w-0">
            <x-ui.badge :status="$booking->status" />
            <span class="text-heading-3 text-ink tabular-nums">
                Rp{{ number_format((int) $booking->total_price, 0, ',', '.') }}
            </span>
        </div>

        <x-icons.chevron-right class="hidden md:block w-4 h-4 text-muted group-hover:text-ink transition-colors duration-150 shrink-0" />
    </div>
</a>
