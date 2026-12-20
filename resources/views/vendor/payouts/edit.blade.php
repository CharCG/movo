<x-app-layout :title="__('vendor.payouts.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('vendor.payouts.heading') }}</h1>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-vendor.tabs />

        {{-- 2-Column Summary Strip --}}
        <section class="border border-border bg-canvas grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-border tabular-nums">
            <div class="p-6 min-w-0">
                <p class="text-caption uppercase tracking-[0.06em] text-muted">
                    {{ __('vendor.payouts.kpi_paid_this_month') }}
                </p>
                <p class="text-heading-1 text-ink mt-2">
                    Rp{{ number_format((int) $paidThisMonthTotal, 0, ',', '.') }}
                </p>
            </div>

            <div class="p-6 min-w-0">
                <p class="text-caption uppercase tracking-[0.06em] text-muted">
                    {{ __('vendor.payouts.kpi_total_settled') }}
                </p>
                <p class="text-heading-1 text-ink mt-2">
                    Rp{{ number_format((int) $totalSettled, 0, ',', '.') }}
                </p>
            </div>
        </section>

        {{-- Bank Account Form --}}
        <div class="max-w-2xl">
            <section class="border border-border bg-canvas p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-heading-2 text-ink">{{ __('vendor.payouts.form_heading') }}</h2>
                    <p class="text-body-s text-muted mt-1">{{ __('vendor.payouts.form_subtitle') }}</p>
                </div>

                <form method="POST" action="{{ route('vendor.payout-settings.update') }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <x-ui.input
                        name="bank_name"
                        :label="__('vendor.payouts.bank_name_label')"
                        :value="$profile?->bank_name"
                        :placeholder="__('vendor.payouts.bank_name_placeholder')"
                        required
                    />

                    <x-ui.input
                        name="bank_account_number"
                        :label="__('vendor.payouts.account_number_label')"
                        :value="$profile?->bank_account_number"
                        :placeholder="__('vendor.payouts.account_number_placeholder')"
                        input-class="font-mono tabular-nums"
                        required
                    />

                    <x-ui.input
                        name="bank_account_holder"
                        :label="__('vendor.payouts.account_holder_label')"
                        :value="$profile?->bank_account_holder"
                        :placeholder="__('vendor.payouts.account_holder_placeholder')"
                        required
                    />

                    <x-ui.button type="submit">
                        {{ __('vendor.payouts.save_cta') }}
                    </x-ui.button>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
