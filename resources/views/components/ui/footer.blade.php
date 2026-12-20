@php
    $user = auth()->user();
    $linkClass = 'text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
@endphp

<footer {{ $attributes->merge(['class' => 'bg-canvas border-t border-border']) }}>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 pt-12 sm:pt-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 sm:gap-10 pb-12">
            <div class="md:col-span-5 space-y-3">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                >
                    <x-ui.logo size="md" />
                </a>

                <p class="text-body-s text-muted max-w-xs">
                    {{ __('nav.footer.tagline') }}
                </p>
            </div>

            <div class="md:col-span-5 md:col-start-8 grid grid-cols-2 gap-8">
                <div>
                    <p class="text-caption font-semibold uppercase tracking-[0.08em] text-ink mb-4">
                        {{ __('nav.footer.navigation') }}
                    </p>
                    <ul class="space-y-3 text-body-s">
                        <li>
                            <a href="{{ route('home') }}" class="{{ $linkClass }}">
                                {{ __('nav.venues') }}
                            </a>
                        </li>

                        @if (! $user || $user->isCustomer())
                            <li>
                                <a href="{{ route('customer.bookings.index') }}" class="{{ $linkClass }}">
                                    {{ __('nav.bookings') }}
                                </a>
                            </li>
                        @elseif ($user->isVendor() || $user->isAdmin())
                            <li>
                                <a href="{{ $user->isVendor() ? route('vendor.dashboard') : route('admin.dashboard') }}" class="{{ $linkClass }}">
                                    {{ __('nav.dashboard') }}
                                </a>
                            </li>
                        @endif

                        @guest
                            <li>
                                <a href="{{ route('register', ['role' => 'vendor']) }}" class="{{ $linkClass }}">
                                    {{ __('customer.home.vendor_cta_button') }}
                                </a>
                            </li>
                        @endguest
                    </ul>
                </div>

                <div>
                    <p class="text-caption font-semibold uppercase tracking-[0.08em] text-ink mb-4">
                        {{ __('nav.footer.connect') }}
                    </p>
                    <ul class="space-y-3 text-body-s">
                        <li>
                            <a href="mailto:hello@movo.id" class="{{ $linkClass }}">
                                hello@movo.id
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-border py-6 text-caption text-muted">
            <p class="tabular-nums text-center sm:text-left">
                {{ __('nav.footer.copyright', ['year' => date('Y')]) }}
            </p>
        </div>
    </div>
</footer>
