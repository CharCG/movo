<nav aria-label="{{ __('admin.tabs.dashboard') }}" {{ $attributes->merge(['class' => 'border-b border-border flex flex-wrap items-center gap-x-6']) }}>
    <x-ui.tab :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
        {{ __('admin.tabs.dashboard') }}
    </x-ui.tab>

    <x-ui.tab :href="route('admin.venues.index')" :active="request()->routeIs('admin.venues.*')">
        {{ __('admin.tabs.venues') }}
    </x-ui.tab>

    <x-ui.tab :href="route('admin.transactions.index')" :active="request()->routeIs('admin.transactions.*')">
        {{ __('admin.tabs.transactions') }}
    </x-ui.tab>

    <x-ui.tab :href="route('admin.sport-categories.index')" :active="request()->routeIs('admin.sport-categories.*')">
        {{ __('admin.tabs.categories') }}
    </x-ui.tab>
</nav>
