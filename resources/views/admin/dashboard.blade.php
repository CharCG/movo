@php
    $todayLabel = now()->locale(app()->getLocale())->isoFormat('dddd, D MMMM YYYY');
@endphp

<x-app-layout :title="__('admin.dashboard.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('admin.dashboard.heading') }}</h1>
            <p class="text-body-s text-muted mt-1">{{ $todayLabel }}</p>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-admin.tabs />

        {{-- 3-Column KPI Grid --}}
        <section class="border border-border bg-canvas grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-border tabular-nums">
            <div class="p-6 min-w-0">
                <p class="text-caption uppercase tracking-[0.06em] text-muted">
                    {{ __('admin.dashboard.kpi_venues') }}
                </p>
                <p class="text-heading-1 text-ink mt-2">
                    {{ $venuesCount }}
                </p>
                <p class="text-body-s text-muted mt-1">
                    {{ __('admin.dashboard.kpi_active_venues', ['count' => $activeVenuesCount]) }}
                </p>
            </div>

            <div class="p-6 min-w-0">
                <p class="text-caption uppercase tracking-[0.06em] text-muted">
                    {{ __('admin.dashboard.kpi_users') }}
                </p>
                <p class="text-heading-1 text-ink mt-2">
                    {{ $usersCount }}
                </p>
                <p class="text-body-s text-muted mt-1">
                    {{ __('admin.dashboard.kpi_users_breakdown', ['customers' => $customersCount, 'vendors' => $vendorsCount, 'admins' => $adminsCount]) }}
                </p>
            </div>

            <div class="p-6 min-w-0">
                <p class="text-caption uppercase tracking-[0.06em] text-muted">
                    {{ __('admin.dashboard.kpi_transactions') }}
                </p>
                <p class="text-heading-1 text-ink mt-2">
                    {{ $transactionsCount }}
                </p>
                <p class="text-body-s text-muted mt-1">
                    {{ __('admin.dashboard.kpi_paid_total', ['amount' => 'Rp'.number_format((int) $paidTotal, 0, ',', '.')]) }}
                </p>
            </div>
        </section>

        {{-- Recent Transactions --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-heading-2 text-ink">{{ __('admin.dashboard.recent_transactions_heading') }}</h2>
                <x-ui.text-link :href="route('admin.transactions.index')">
                    {{ __('admin.dashboard.view_all_transactions') }}
                </x-ui.text-link>
            </div>

            <x-bookings.table
                :bookings="$recentTransactions"
                show-route="admin.transactions.show"
                :empty-title="__('admin.dashboard.empty_transactions_title')"
                :empty-body="__('admin.dashboard.empty_transactions_body')"
            />
        </section>
    </div>
</x-app-layout>
