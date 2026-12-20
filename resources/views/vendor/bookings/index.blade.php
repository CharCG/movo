@php
    $hasFilters = ($filters['q'] ?? '') !== '' || ($filters['status'] ?? '') !== '' || ($filters['date'] ?? '') !== '';
@endphp

<x-app-layout :title="__('vendor.bookings.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('vendor.bookings.heading') }}</h1>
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
                    :title="__('vendor.bookings.no_venue_title')"
                    :body="__('vendor.bookings.no_venue_body')"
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
            {{-- Filter Bar --}}
            <form method="GET" action="{{ route('vendor.bookings.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                <div class="relative flex-1 flex items-center min-w-0">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.magnifying-glass class="w-4 h-4" />
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $filters['q'] }}"
                        aria-label="{{ __('vendor.bookings.search_placeholder') }}"
                        placeholder="{{ __('vendor.bookings.search_placeholder') }}"
                        class="h-11 w-full border border-border-strong bg-canvas pl-10 pr-4 text-body-s text-ink placeholder:text-subtle hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    />
                </div>

                <div class="relative md:w-56 shrink-0 flex items-center">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.hourglass-half class="w-3.5 h-3.5" />
                    </span>
                    <select
                        name="status"
                        onchange="this.form.submit()"
                        aria-label="{{ __('vendor.bookings.col_status') }}"
                        class="appearance-none bg-none h-11 w-full border border-border-strong bg-canvas pl-10 pr-10 text-body-s text-ink hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    >
                        <option value="">{{ __('vendor.bookings.all_statuses') }}</option>
                        @foreach ($statuses as $statusCase)
                            <option value="{{ $statusCase->value }}" @selected($filters['status'] === $statusCase->value)>
                                {{ __('nav.status.'.$statusCase->value) }}
                            </option>
                        @endforeach
                    </select>
                    <span class="pointer-events-none absolute right-4 text-muted flex items-center">
                        <x-icons.chevron-down class="w-3.5 h-3.5" />
                    </span>
                </div>

                <div class="relative md:w-52 shrink-0 flex items-center">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.calendar class="w-4 h-4" />
                    </span>
                    <input
                        type="date"
                        name="date"
                        value="{{ $filters['date'] }}"
                        onchange="this.form.submit()"
                        aria-label="{{ __('vendor.bookings.col_date_time') }}"
                        class="h-11 w-full border border-border-strong bg-canvas pl-10 pr-4 text-body-s text-ink tabular-nums hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    />
                </div>
            </form>

            <div class="space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-border">
                    <p class="text-label text-muted tabular-nums">
                        {{ __('vendor.bookings.results_count', ['count' => $bookings->total()]) }}
                    </p>

                    @if ($hasFilters)
                        <x-ui.text-link :href="route('vendor.bookings.index')" variant="secondary">
                            {{ __('vendor.bookings.clear_filters') }}
                        </x-ui.text-link>
                    @endif
                </div>

                <x-vendor.bookings-table :bookings="$bookings" />

                <div class="flex justify-center pt-4">
                    <x-ui.pagination :paginator="$bookings" />
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
