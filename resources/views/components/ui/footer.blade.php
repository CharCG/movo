@php
    $user = auth()->user();
@endphp

<footer {{ $attributes->merge(['class' => 'bg-canvas border-t border-border overflow-hidden']) }}>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 pt-12 sm:pt-16">
        {{-- Upper Editorial Multi-Column Grid --}}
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
                            <a href="{{ route('home') }}" class="text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                {{ __('nav.venues') }}
                            </a>
                        </li>

                        @if (! $user || $user->isCustomer())
                            <li>
                                <a href="{{ route('customer.bookings.index') }}" class="text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                    {{ __('nav.bookings') }}
                                </a>
                            </li>
                        @elseif ($user->isVendor())
                            <li>
                                <a href="{{ route('vendor.dashboard') }}" class="text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                    {{ __('nav.dashboard') }}
                                </a>
                            </li>
                        @elseif ($user->isAdmin())
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                    {{ __('nav.dashboard') }}
                                </a>
                            </li>
                        @endif

                        @guest
                            <li>
                                <a href="{{ route('register', ['role' => 'vendor']) }}" class="text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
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
                            <a href="mailto:hello@movo.id" class="text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                hello@movo.id
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Middle Hairline Meta Row --}}
        <div class="border-t border-border py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-caption text-muted">
            <p class="tabular-nums text-center sm:text-left">
                {{ __('nav.footer.copyright', ['year' => date('Y')]) }}
            </p>

            <a
                href="mailto:hello@movo.id"
                class="text-muted hover:text-ink transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
            >
                hello@movo.id
            </a>
        </div>

        {{-- Bottom Oversized Movo Logo Watermark --}}
        {{-- <div class="pt-4 sm:pt-6 select-none pointer-events-none" aria-hidden="true">
            <x-ui.logo tone="dark" size="full" aria-hidden="true" class="block opacity-[0.07] translate-y-[18%]" />
        </div> --}}
    </div>
</footer>
