<nav aria-label="{{ __('vendor.tabs.dashboard') }}" {{ $attributes->merge(['class' => 'border-b border-border flex flex-wrap items-center gap-x-6']) }}>
    <x-ui.tab :href="route('vendor.dashboard')" :active="request()->routeIs('vendor.dashboard')">
        {{ __('vendor.tabs.dashboard') }}
    </x-ui.tab>

    <x-ui.tab :href="route('vendor.schedule')" :active="request()->routeIs('vendor.schedule')">
        {{ __('vendor.tabs.schedule') }}
    </x-ui.tab>

    <x-ui.tab :href="route('vendor.bookings.index')" :active="request()->routeIs('vendor.bookings.*')">
        {{ __('vendor.tabs.bookings') }}
    </x-ui.tab>

    <x-ui.tab :href="route('vendor.venues.index')" :active="request()->routeIs('vendor.venues.*')">
        {{ __('vendor.tabs.venues') }}
    </x-ui.tab>

    <x-ui.tab :href="route('vendor.reviews.index')" :active="request()->routeIs('vendor.reviews.*')">
        {{ __('vendor.tabs.reviews') }}
    </x-ui.tab>

    <x-ui.tab :href="route('vendor.payout-settings.edit')" :active="request()->routeIs('vendor.payout-settings.*')">
        {{ __('vendor.tabs.payouts') }}
    </x-ui.tab>
</nav>
