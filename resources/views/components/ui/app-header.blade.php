@props([
    'transparent' => false,
])

@php
    $user = auth()->user();
@endphp

<header
    x-data="{ mobileOpen: false, scrolled: false }"
    @if ($transparent)
        x-init="scrolled = window.scrollY > 40"
        @scroll.window="scrolled = window.scrollY > 40"
        :class="(scrolled || mobileOpen)
            ? 'bg-canvas border-b border-border text-ink'
            : 'bg-transparent border-b border-transparent text-canvas'"
    @endif
    {{ $attributes->merge([
        'class' => $transparent
            ? 'fixed inset-x-0 top-0 z-40 transition-colors duration-150'
            : 'sticky top-0 z-40 bg-canvas border-b border-border text-ink',
    ]) }}
>
    <div class="max-w-[1440px] mx-auto h-16 md:h-20 px-4 sm:px-6 lg:px-10 flex md:grid md:grid-cols-[1fr_auto_1fr] items-center justify-between gap-4">
        {{-- Left: Wordmark --}}
        <div class="flex items-center justify-start min-w-0">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
            >
                @if ($transparent)
                    <span x-show="!scrolled && !mobileOpen" class="inline-flex items-center">
                        <x-ui.logo tone="light" size="md" />
                    </span>
                    <span x-show="scrolled || mobileOpen" x-cloak class="inline-flex items-center">
                        <x-ui.logo tone="dark" size="md" />
                    </span>
                @else
                    <x-ui.logo tone="dark" size="md" />
                @endif
            </a>
        </div>

        {{-- Center: Primary Nav --}}
        <nav class="hidden md:flex items-center justify-center gap-8" aria-label="{{ __('nav.aria.primary_nav') }}">
            @php
                $venuesActive = request()->routeIs('home') || request()->routeIs('venues.*');
                $bookingsActive = request()->routeIs('customer.bookings.*') || request()->routeIs('customer.checkout.*');
                $vendorActive = request()->routeIs('vendor.*');
                $adminActive = request()->routeIs('admin.*');
            @endphp

            @if ($transparent)
                <a
                    href="{{ route('home') }}"
                    @if ($venuesActive) aria-current="page" @endif
                    :class="scrolled
                        ? '{{ $venuesActive ? 'text-ink font-semibold border-ink' : 'text-muted hover:text-ink border-transparent font-medium' }}'
                        : '{{ $venuesActive ? 'text-canvas font-semibold border-canvas' : 'text-canvas/80 hover:text-canvas border-transparent font-medium' }}'"
                    class="inline-flex items-center h-11 px-1 text-body-s border-b-2 transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap"
                >
                    {{ __('nav.venues') }}
                </a>

                @if (! $user || $user->isCustomer())
                    <a
                        href="{{ route('customer.bookings.index') }}"
                        @if ($bookingsActive) aria-current="page" @endif
                        :class="scrolled
                            ? '{{ $bookingsActive ? 'text-ink font-semibold border-ink' : 'text-muted hover:text-ink border-transparent font-medium' }}'
                            : '{{ $bookingsActive ? 'text-canvas font-semibold border-canvas' : 'text-canvas/80 hover:text-canvas border-transparent font-medium' }}'"
                        class="inline-flex items-center h-11 px-1 text-body-s border-b-2 transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap"
                    >
                        {{ __('nav.bookings') }}
                    </a>
                @elseif ($user->isVendor())
                    <a
                        href="{{ route('vendor.dashboard') }}"
                        @if ($vendorActive) aria-current="page" @endif
                        :class="scrolled
                            ? '{{ $vendorActive ? 'text-ink font-semibold border-ink' : 'text-muted hover:text-ink border-transparent font-medium' }}'
                            : '{{ $vendorActive ? 'text-canvas font-semibold border-canvas' : 'text-canvas/80 hover:text-canvas border-transparent font-medium' }}'"
                        class="inline-flex items-center h-11 px-1 text-body-s border-b-2 transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap"
                    >
                        {{ __('nav.dashboard') }}
                    </a>
                @elseif ($user->isAdmin())
                    <a
                        href="{{ route('admin.dashboard') }}"
                        @if ($adminActive) aria-current="page" @endif
                        :class="scrolled
                            ? '{{ $adminActive ? 'text-ink font-semibold border-ink' : 'text-muted hover:text-ink border-transparent font-medium' }}'
                            : '{{ $adminActive ? 'text-canvas font-semibold border-canvas' : 'text-canvas/80 hover:text-canvas border-transparent font-medium' }}'"
                        class="inline-flex items-center h-11 px-1 text-body-s border-b-2 transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap"
                    >
                        {{ __('nav.dashboard') }}
                    </a>
                @endif
            @else
                <x-ui.nav-link :href="route('home')" :active="$venuesActive">
                    {{ __('nav.venues') }}
                </x-ui.nav-link>

                @if (! $user || $user->isCustomer())
                    <x-ui.nav-link :href="route('customer.bookings.index')" :active="$bookingsActive">
                        {{ __('nav.bookings') }}
                    </x-ui.nav-link>
                @elseif ($user->isVendor())
                    <x-ui.nav-link :href="route('vendor.dashboard')" :active="$vendorActive">
                        {{ __('nav.dashboard') }}
                    </x-ui.nav-link>
                @elseif ($user->isAdmin())
                    <x-ui.nav-link :href="route('admin.dashboard')" :active="$adminActive">
                        {{ __('nav.dashboard') }}
                    </x-ui.nav-link>
                @endif
            @endif
        </nav>

        {{-- Right: Locale Switcher + Auth / Profile --}}
        <div class="hidden md:flex items-center justify-end gap-3 shrink-0">
            @if ($transparent)
                <div x-show="!scrolled">
                    <x-ui.locale-switcher tone="dark" />
                </div>
                <div x-show="scrolled" x-cloak>
                    <x-ui.locale-switcher tone="light" />
                </div>
            @else
                <x-ui.locale-switcher tone="light" />
            @endif

            @auth
                <details class="relative">
                    <summary
                        @if ($transparent)
                            :class="scrolled
                                ? 'border-border bg-canvas hover:border-ink text-ink'
                                : 'border-canvas bg-canvas hover:bg-surface text-ink'"
                        @endif
                        class="list-none inline-flex items-center gap-2 pl-2 pr-3 h-10 border border-border bg-canvas text-ink hover:border-ink cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent transition-colors duration-150"
                    >
                        <x-ui.avatar :name="$user->name" size="sm" />
                        <span class="text-label text-ink max-w-36 truncate">{{ $user->name }}</span>
                        <x-icons.chevron-down class="w-3.5 h-3.5 text-muted" />
                    </summary>

                    <div class="absolute right-0 mt-1 w-56 bg-canvas border border-border py-1 z-50">
                        <div class="px-4 py-3 border-b border-border">
                            <p class="text-label text-ink truncate">{{ $user->name }}</p>
                            <p class="text-caption text-muted truncate">{{ $user->role->label() }}</p>
                        </div>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2 px-4 py-3 text-body-s text-ink hover:bg-surface transition-colors duration-150"
                        >
                            <x-icons.user class="w-3.5 h-3.5 text-muted" />
                            <span>{{ __('nav.profile') }}</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full flex items-center gap-2 px-4 py-3 text-body-s text-danger hover:bg-danger-surface transition-colors duration-150 text-left"
                            >
                                <x-icons.right-from-bracket class="w-3.5 h-3.5" />
                                <span>{{ __('nav.logout') }}</span>
                            </button>
                        </form>
                    </div>
                </details>
            @else
                @if ($transparent)
                    <a
                        href="{{ route('login') }}"
                        :class="scrolled ? 'text-muted hover:text-ink' : 'text-canvas/85 hover:text-canvas'"
                        class="inline-flex items-center h-10 px-3 text-label transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap"
                    >
                        {{ __('nav.login') }}
                    </a>
                    <a
                        href="{{ route('register') }}"
                        :class="scrolled
                            ? 'bg-accent text-canvas border-accent hover:bg-accent-hover'
                            : 'bg-canvas text-ink border-canvas hover:bg-surface'"
                        class="inline-flex items-center justify-center h-10 px-4 border text-label font-medium transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap"
                    >
                        {{ __('nav.register') }}
                    </a>
                @else
                    <x-ui.button variant="ghost" size="sm" :href="route('login')">
                        {{ __('nav.login') }}
                    </x-ui.button>
                    <x-ui.button variant="primary" size="sm" :href="route('register')">
                        {{ __('nav.register') }}
                    </x-ui.button>
                @endif
            @endauth
        </div>

        {{-- Mobile Controls --}}
        <div class="flex md:hidden items-center gap-2">
            @if ($transparent)
                <div x-show="!scrolled && !mobileOpen">
                    <x-ui.locale-switcher tone="dark" />
                </div>
                <div x-show="scrolled || mobileOpen" x-cloak>
                    <x-ui.locale-switcher tone="light" />
                </div>
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="{{ __('nav.aria.open_menu') }}"
                    :aria-expanded="mobileOpen.toString()"
                    :class="(scrolled || mobileOpen)
                        ? 'text-ink border-border hover:border-ink'
                        : 'text-canvas border-canvas/30 bg-ink/40 hover:border-canvas'"
                    class="inline-flex items-center justify-center size-11 border transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                >
                    <span x-show="!mobileOpen"><x-icons.bars class="w-4 h-4" /></span>
                    <span x-show="mobileOpen" x-cloak><x-icons.x class="w-4 h-4" /></span>
                </button>
            @else
                <x-ui.locale-switcher tone="light" />
                <x-ui.icon-button variant="secondary" :label="__('nav.aria.open_menu')" @click="mobileOpen = !mobileOpen">
                    <span x-show="!mobileOpen"><x-icons.bars class="w-4 h-4" /></span>
                    <span x-show="mobileOpen" x-cloak><x-icons.x class="w-4 h-4" /></span>
                </x-ui.icon-button>
            @endif
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition-opacity duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="md:hidden border-t border-border bg-canvas text-ink px-4 py-4 space-y-2"
    >
        <x-ui.nav-link :href="route('home')" :active="$venuesActive" class="w-full min-h-11">
            {{ __('nav.venues') }}
        </x-ui.nav-link>

        @if (! $user || $user->isCustomer())
            <x-ui.nav-link :href="route('customer.bookings.index')" :active="$bookingsActive" class="w-full min-h-11">
                {{ __('nav.bookings') }}
            </x-ui.nav-link>
        @elseif ($user->isVendor())
            <x-ui.nav-link :href="route('vendor.dashboard')" :active="$vendorActive" class="w-full min-h-11">
                {{ __('nav.dashboard') }}
            </x-ui.nav-link>
        @elseif ($user->isAdmin())
            <x-ui.nav-link :href="route('admin.dashboard')" :active="$adminActive" class="w-full min-h-11">
                {{ __('nav.dashboard') }}
            </x-ui.nav-link>
        @endif

        @auth
            <div class="pt-4 mt-4 border-t border-border flex items-center justify-between gap-3">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 min-w-0 min-h-11">
                    <x-ui.avatar :name="$user->name" size="sm" />
                    <span class="text-label text-ink truncate">{{ $user->name }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-ui.button type="submit" variant="ghost" size="sm">
                        {{ __('nav.logout') }}
                    </x-ui.button>
                </form>
            </div>
        @else
            <div class="pt-4 mt-4 border-t border-border grid grid-cols-2 gap-3">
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
