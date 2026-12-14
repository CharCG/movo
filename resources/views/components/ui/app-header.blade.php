@php
    $user = auth()->user();
@endphp

<header
    x-data="{ mobileOpen: false }"
    {{ $attributes->merge(['class' => 'sticky top-0 z-40 bg-canvas border-b border-subtle']) }}
>
    <div class="max-w-[1440px] mx-auto h-16 md:h-[72px] px-4 sm:px-6 lg:px-10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-8 min-w-0">
            <a href="{{ route('home') }}" class="inline-flex items-center focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm">
                <x-ui.logo size="md" />
            </a>

            <nav class="hidden md:flex items-center gap-6" aria-label="Primary">
                <x-ui.nav-link :href="route('venues.index')" :active="request()->routeIs('venues.*') || request()->routeIs('home')">
                    {{ __('nav.venues') }}
                </x-ui.nav-link>

                @auth
                    @if ($user->isCustomer())
                        <x-ui.nav-link :href="route('customer.bookings.index')" :active="request()->routeIs('customer.bookings.*')">
                            {{ __('nav.bookings') }}
                        </x-ui.nav-link>
                    @elseif ($user->isVendor())
                        <x-ui.nav-link :href="route('vendor.dashboard')" :active="request()->routeIs('vendor.*')">
                            {{ __('nav.dashboard') }}
                        </x-ui.nav-link>
                    @elseif ($user->isAdmin())
                        <x-ui.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            {{ __('nav.dashboard') }}
                        </x-ui.nav-link>
                    @endif
                @endauth
            </nav>
        </div>

        <div class="hidden md:flex items-center gap-3 shrink-0">
            <x-ui.locale-switcher />

            @auth
                <details class="relative">
                    <summary class="list-none inline-flex items-center gap-2 pl-1.5 pr-2.5 py-1 rounded-full hover:bg-subtle cursor-pointer focus-visible:outline-none focus-visible:shadow-focus-ring transition-colors">
                        <x-ui.avatar :name="$user->name" size="sm" />
                        <span class="text-label-m text-primary max-w-[140px] truncate">{{ $user->name }}</span>
                        <x-icons.chevron-down class="w-3.5 h-3.5 text-secondary" />
                    </summary>

                    <div class="absolute right-0 mt-2 w-52 rounded-lg bg-canvas border border-subtle shadow-overlay py-1.5 z-50">
                        <div class="px-4 py-2 border-b border-subtle">
                            <p class="text-label-m text-primary truncate">{{ $user->name }}</p>
                            <p class="text-caption text-secondary truncate">{{ $user->role->label() }}</p>
                        </div>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2.5 px-4 py-2 text-body-s text-primary hover:bg-subtle transition-colors"
                        >
                            <x-icons.user class="w-3.5 h-3.5 text-secondary" />
                            <span>Profile</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full flex items-center gap-2.5 px-4 py-2 text-body-s text-danger hover:bg-danger-subtle transition-colors text-left"
                            >
                                <x-icons.right-from-bracket class="w-3.5 h-3.5" />
                                <span>{{ __('nav.logout') }}</span>
                            </button>
                        </form>
                    </div>
                </details>
            @else
                <x-ui.button variant="ghost" :href="route('login')">
                    {{ __('nav.login') }}
                </x-ui.button>
                <x-ui.button variant="primary" :href="route('register')">
                    {{ __('nav.register') }}
                </x-ui.button>
            @endauth
        </div>

        <div class="flex md:hidden items-center gap-2">
            <x-ui.locale-switcher />
            <x-ui.icon-button label="Open navigation menu" @click="mobileOpen = !mobileOpen">
                <span x-show="!mobileOpen"><x-icons.bars class="w-4 h-4" /></span>
                <span x-show="mobileOpen" x-cloak><x-icons.xmark class="w-4 h-4" /></span>
            </x-ui.icon-button>
        </div>
    </div>

    <div
        x-show="mobileOpen"
        x-cloak
        x-transition
        class="md:hidden border-t border-subtle bg-canvas px-4 py-4 space-y-2"
    >
        <x-ui.nav-link :href="route('venues.index')" :active="request()->routeIs('venues.*') || request()->routeIs('home')" class="w-full">
            {{ __('nav.venues') }}
        </x-ui.nav-link>

        @auth
            @if ($user->isCustomer())
                <x-ui.nav-link :href="route('customer.bookings.index')" :active="request()->routeIs('customer.bookings.*')" class="w-full">
                    {{ __('nav.bookings') }}
                </x-ui.nav-link>
            @elseif ($user->isVendor())
                <x-ui.nav-link :href="route('vendor.dashboard')" :active="request()->routeIs('vendor.*')" class="w-full">
                    {{ __('nav.dashboard') }}
                </x-ui.nav-link>
            @elseif ($user->isAdmin())
                <x-ui.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" class="w-full">
                    {{ __('nav.dashboard') }}
                </x-ui.nav-link>
            @endif

            <div class="pt-3 mt-3 border-t border-subtle flex items-center justify-between gap-3">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 min-w-0">
                    <x-ui.avatar :name="$user->name" size="sm" />
                    <span class="text-label-m text-primary truncate">{{ $user->name }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-ui.button type="submit" variant="ghost" size="sm">
                        {{ __('nav.logout') }}
                    </x-ui.button>
                </form>
            </div>
        @else
            <div class="pt-3 mt-3 border-t border-subtle grid grid-cols-2 gap-3">
                <x-ui.button variant="secondary" :href="route('login')" class="w-full">
                    {{ __('nav.login') }}
                </x-ui.button>
                <x-ui.button variant="primary" :href="route('register')" class="w-full">
                    {{ __('nav.register') }}
                </x-ui.button>
            </div>
        @endauth
    </div>
</header>
