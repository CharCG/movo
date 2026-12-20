@php
    $todayLabel = now()->locale(app()->getLocale())->isoFormat('dddd, D MMMM YYYY');
    $firstTodayBooking = $todayBookings->first();
    $firstTodaySummary = null;
    if ($firstTodayBooking) {
        $timeRange = $firstTodayBooking->timeRangeLabel();
        $firstTodaySummary = collect([$timeRange !== '' ? $timeRange : null, $firstTodayBooking->court?->name])
            ->filter()
            ->implode(', ');
    }
@endphp

<x-app-layout :title="__('vendor.dashboard.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        {{-- Header --}}
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-heading-1 text-ink truncate">
                    {{ $activeVenue?->name ?? auth()->user()->name }}
                </h1>
                <p class="text-body-s text-muted mt-1">{{ $todayLabel }}</p>
            </div>

            <div class="shrink-0">
                @if ($venues->isEmpty())
                    <x-ui.button :href="route('vendor.venues.create')">
                        <x-icons.plus class="w-3.5 h-3.5" />
                        <span>{{ __('vendor.dashboard.add_venue') }}</span>
                    </x-ui.button>
                @else
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                        <x-ui.button
                            type="button"
                            variant="secondary"
                            @click="open = !open"
                            x-bind:aria-expanded="open.toString()"
                            aria-haspopup="true"
                        >
                            <span>{{ __('vendor.dashboard.change_venue') }}</span>
                            <x-icons.chevron-down class="w-3.5 h-3.5 text-muted" />
                        </x-ui.button>

                        <div
                            x-show="open"
                            x-cloak
                            x-transition:enter="transition-opacity duration-150"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition-opacity duration-100"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute right-0 mt-1 w-64 bg-canvas border border-border py-1 z-30"
                        >
                            @foreach ($venues as $venueOption)
                                @php
                                    $isSelected = $activeVenue && $activeVenue->id === $venueOption->id;
                                @endphp
                                <form method="POST" action="{{ route('vendor.active-venue.switch') }}">
                                    @csrf
                                    <input type="hidden" name="venue_id" value="{{ $venueOption->id }}" />
                                    <button
                                        type="submit"
                                        class="w-full px-4 py-2.5 flex items-center justify-between gap-3 text-left text-body-s transition-colors duration-150 {{ $isSelected ? 'bg-surface text-ink font-medium' : 'text-ink hover:bg-surface' }}"
                                    >
                                        <span class="truncate">{{ $venueOption->name }}</span>
                                        @if ($isSelected)
                                            <x-icons.check class="w-3.5 h-3.5 text-accent shrink-0" />
                                        @endif
                                    </button>
                                </form>
                            @endforeach

                            <div class="border-t border-border mt-1 pt-1">
                                <a
                                    href="{{ route('vendor.venues.create') }}"
                                    class="flex items-center gap-2 px-4 py-2.5 text-body-s font-medium text-accent hover:bg-surface transition-colors duration-150"
                                >
                                    <x-icons.plus class="w-3.5 h-3.5" />
                                    <span>{{ __('vendor.dashboard.add_venue') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-vendor.tabs />

        @if (! $activeVenue)
            <div class="border border-border bg-canvas py-12">
                <x-ui.empty-state
                    :title="__('vendor.dashboard.no_venue_title')"
                    :body="__('vendor.dashboard.no_venue_body')"
                    icon="store"
                >
                    <x-slot:actions>
                        <x-ui.button :href="route('vendor.venues.create')">
                            <x-icons.plus class="w-3.5 h-3.5" />
                            <span>{{ __('vendor.dashboard.add_venue') }}</span>
                        </x-ui.button>
                    </x-slot:actions>
                </x-ui.empty-state>
            </div>
        @else
            {{-- 3-Column KPI Grid --}}
            <section class="border border-border bg-canvas grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-border tabular-nums">
                <div class="p-6 min-w-0">
                    <p class="text-caption uppercase tracking-[0.06em] text-muted">
                        {{ __('vendor.dashboard.kpi_bookings_today') }}
                    </p>
                    <p class="text-heading-1 text-ink mt-2">
                        {{ $todayBookings->count() }}
                    </p>
                    <p class="text-body-s text-muted mt-1 truncate">
                        {{ $firstTodaySummary ?: __('vendor.dashboard.kpi_no_bookings_today') }}
                    </p>
                </div>

                <div class="p-6 min-w-0">
                    <p class="text-caption uppercase tracking-[0.06em] text-muted">
                        {{ __('vendor.dashboard.kpi_paid_this_month') }}
                    </p>
                    <p class="text-heading-1 text-ink mt-2">
                        Rp{{ number_format((int) $paidThisMonthTotal, 0, ',', '.') }}
                    </p>
                    <p class="text-body-s text-muted mt-1">
                        {{ __('vendor.dashboard.kpi_paid_bookings_count', ['count' => $paidThisMonthCount]) }}
                    </p>
                </div>

                <div class="p-6 min-w-0">
                    <p class="text-caption uppercase tracking-[0.06em] text-muted">
                        {{ __('vendor.dashboard.kpi_rating') }}
                    </p>
                    <p class="text-heading-1 text-ink mt-2 inline-flex items-center gap-2">
                        @if ($reviewsCount > 0 && ! is_null($avgRating))
                            <span>{{ number_format((float) $avgRating, 1) }}</span>
                            <x-icons.star class="w-5 h-5 text-star" />
                        @else
                            <span>{{ __('nav.common.new') }}</span>
                        @endif
                    </p>
                    <p class="text-body-s text-muted mt-1">
                        @if ($reviewsCount > 0)
                            {{ __('vendor.dashboard.kpi_reviews_count', ['count' => $reviewsCount]) }}
                        @else
                            {{ __('vendor.dashboard.kpi_no_reviews') }}
                        @endif
                    </p>
                </div>
            </section>

            {{-- Today Bookings --}}
            <section class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-heading-2 text-ink">{{ __('vendor.dashboard.today_heading') }}</h2>
                    <x-ui.text-link :href="route('vendor.bookings.index')">
                        {{ __('vendor.dashboard.view_all_bookings') }}
                    </x-ui.text-link>
                </div>

                <x-vendor.bookings-table
                    :bookings="$todayBookings"
                    :empty-title="__('vendor.dashboard.today_empty_title')"
                    :empty-body="__('vendor.dashboard.today_empty_body')"
                />
            </section>

            {{-- Reviews --}}
            <section class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-heading-2 text-ink">{{ __('vendor.dashboard.reviews_heading') }}</h2>
                    @if ($reviewsCount > 0)
                        <x-ui.text-link :href="route('vendor.reviews.index')">
                            {{ __('vendor.dashboard.view_all_reviews') }}
                        </x-ui.text-link>
                    @endif
                </div>

                @if ($recentReviews->isEmpty())
                    <div class="border border-border bg-canvas py-12">
                        <x-ui.empty-state
                            :title="__('vendor.dashboard.reviews_empty_title')"
                            :body="__('vendor.dashboard.reviews_empty_body')"
                            icon="star"
                        />
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($recentReviews as $review)
                            <x-cards.review-card :review="$review" />
                        @endforeach
                    </div>
                @endif
            </section>
        @endif
    </div>
</x-app-layout>
