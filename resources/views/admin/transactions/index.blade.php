@php
    $hasFilters = ($filters['q'] ?? '') !== '' || ($filters['status'] ?? '') !== '' || ($filters['date'] ?? '') !== '';
@endphp

<x-app-layout :title="__('admin.transactions.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('admin.transactions.heading') }}</h1>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-admin.tabs />

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
            <div class="relative flex-1 flex items-center min-w-0">
                <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                    <x-icons.magnifying-glass class="w-4 h-4" />
                </span>
                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] }}"
                    aria-label="{{ __('admin.transactions.search_placeholder') }}"
                    placeholder="{{ __('admin.transactions.search_placeholder') }}"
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
                    <option value="">{{ __('admin.transactions.all_statuses') }}</option>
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
                    {{ __('admin.transactions.results_count', ['count' => $transactions->total()]) }}
                </p>

                @if ($hasFilters)
                    <x-ui.text-link :href="route('admin.transactions.index')" variant="secondary">
                        {{ __('admin.transactions.clear_filters') }}
                    </x-ui.text-link>
                @endif
            </div>

            <x-bookings.table
                :bookings="$transactions"
                show-route="admin.transactions.show"
                :empty-title="__('admin.transactions.empty_title')"
                :empty-body="__('admin.transactions.empty_body')"
            />

            <div class="flex justify-center pt-4">
                <x-ui.pagination :paginator="$transactions" />
            </div>
        </div>
    </div>
</x-app-layout>
