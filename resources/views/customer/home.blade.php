<x-app-layout :title="__('customer.home.page_title')" :transparent-header="true">
    <div
        x-data="{
            q: @js($filters['q']),
            sport: @js($filters['sport']),
            city: @js($filters['city']),
            date: @js($filters['date']),
            sort: @js($filters['sort']),
            loading: false,
            controller: null,
            async applyFilters() {
                if (this.controller) this.controller.abort();
                this.controller = new AbortController();
                this.loading = true;

                const params = new URLSearchParams();
                if (this.q.trim()) params.set('q', this.q.trim());
                if (this.sport) params.set('sport', this.sport);
                if (this.city) params.set('city', this.city);
                if (this.date) params.set('date', this.date);
                if (this.sort && this.sort !== 'newest') params.set('sort', this.sort);

                const qs = params.toString();
                const targetUrl = qs ? @js(route('home')) + '?' + qs : @js(route('home'));

                try {
                    const res = await fetch(targetUrl, {
                        headers: { 'X-Partial': 'venues' },
                        signal: this.controller.signal,
                    });
                    if (!res.ok) return;
                    $refs.results.innerHTML = await res.text();
                    window.history.replaceState({}, '', targetUrl);
                } catch (e) {
                    if (e.name !== 'AbortError') throw e;
                } finally {
                    this.loading = false;
                }
            }
        }"
    >
        {{-- Full-Bleed Dark-Tinted Hero --}}
        <section class="relative overflow-hidden bg-ink min-h-[480px] sm:min-h-[520px] lg:h-[60vh] lg:min-h-[520px] lg:max-h-[640px] flex items-end">
            <img
                src="{{ asset('images/hero-court.jpg') }}"
                alt=""
                aria-hidden="true"
                class="pointer-events-none select-none absolute inset-0 w-full h-full object-cover object-center"
            />
            <div
                aria-hidden="true"
                class="pointer-events-none select-none absolute inset-0"
                style="background: linear-gradient(180deg, rgb(var(--color-ink) / 0.65) 0%, transparent 35%);"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none select-none absolute inset-0"
                style="background: linear-gradient(90deg, rgb(var(--color-ink) / 0.90) 0%, rgb(var(--color-ink) / 0.62) 50%, rgb(var(--color-ink) / 0.30) 100%);"
            ></div>

            <div class="relative z-10 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 pt-28 pb-12 sm:pb-16 flex flex-col lg:flex-row lg:items-end justify-between gap-6 lg:gap-12">
                <h1 class="text-[2.25rem] sm:text-[3rem] lg:text-[3.5rem] leading-[1.04] tracking-[-0.03em] font-semibold text-canvas max-w-xl">
                    {{ __('customer.home.hero_title') }}
                </h1>

                <div class="max-w-sm space-y-5">
                    <p class="text-body-m text-canvas/85">
                        {{ __('customer.home.hero_subtitle') }}
                    </p>

                    <div>
                        <x-ui.button variant="white" size="lg" href="#discover-catalog">
                            <span>{{ __('nav.venues') }}</span>
                            <x-icons.arrow-right class="w-4 h-4" />
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </section>

        {{-- Search, Filter & Catalog --}}
        <div id="discover-catalog" class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-10 sm:py-14 space-y-10">
            <form
                method="GET"
                action="{{ route('home') }}"
                @submit.prevent="applyFilters()"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.6fr)_repeat(4,minmax(0,1fr))] gap-3 items-center"
            >
                {{-- Search --}}
                <div class="relative flex items-center sm:col-span-2 lg:col-span-1">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.magnifying-glass class="w-4 h-4" />
                    </span>
                    <input
                        type="text"
                        name="q"
                        x-model="q"
                        @input.debounce.250ms="applyFilters()"
                        aria-label="{{ __('customer.home.search_label') }}"
                        placeholder="{{ __('customer.home.search_placeholder') }}"
                        class="h-11 w-full border border-border-strong bg-canvas pl-10 pr-4 text-body-s text-ink placeholder:text-subtle hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    />
                </div>

                {{-- Sport --}}
                <div class="relative flex items-center min-w-0">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.court-sport class="w-4 h-4" />
                    </span>
                    <select
                        name="sport"
                        x-model="sport"
                        @change="applyFilters()"
                        aria-label="{{ __('customer.home.sport_label') }}"
                        class="appearance-none bg-none h-11 w-full border border-border-strong bg-canvas pl-10 pr-10 text-body-s font-medium text-ink hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    >
                        <option value="">{{ __('customer.home.all_sports') }}</option>
                        @foreach ($sportCategories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <span class="pointer-events-none absolute right-4 text-muted flex items-center">
                        <x-icons.chevron-down class="w-3.5 h-3.5" />
                    </span>
                </div>

                {{-- City --}}
                <div class="relative flex items-center min-w-0">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.location-dot class="w-4 h-4" />
                    </span>
                    <select
                        name="city"
                        x-model="city"
                        @change="applyFilters()"
                        aria-label="{{ __('customer.home.city_label') }}"
                        class="appearance-none bg-none h-11 w-full border border-border-strong bg-canvas pl-10 pr-10 text-body-s font-medium text-ink hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    >
                        <option value="">{{ __('customer.home.all_cities') }}</option>
                        @foreach ($cities as $cityName)
                            <option value="{{ $cityName }}">{{ $cityName }}</option>
                        @endforeach
                    </select>
                    <span class="pointer-events-none absolute right-4 text-muted flex items-center">
                        <x-icons.chevron-down class="w-3.5 h-3.5" />
                    </span>
                </div>

                {{-- Date --}}
                <div class="relative flex items-center min-w-0">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.calendar class="w-4 h-4" />
                    </span>
                    <input
                        type="date"
                        name="date"
                        x-model="date"
                        @change="applyFilters()"
                        min="{{ now()->toDateString() }}"
                        aria-label="{{ __('customer.home.date_label') }}"
                        class="h-11 w-full border border-border-strong bg-canvas pl-10 pr-4 text-body-s font-medium text-ink tabular-nums hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    />
                </div>

                {{-- Sort --}}
                <div class="relative flex items-center min-w-0">
                    <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                        <x-icons.arrow-up-arrow-down class="w-4 h-4" />
                    </span>
                    <select
                        name="sort"
                        x-model="sort"
                        @change="applyFilters()"
                        aria-label="{{ __('customer.home.sort_label') }}"
                        class="appearance-none bg-none h-11 w-full border border-border-strong bg-canvas pl-10 pr-10 text-body-s font-medium text-ink hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                    >
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>{{ __('customer.home.sort_newest') }}</option>
                        <option value="rating_desc" @selected(($filters['sort'] ?? 'newest') === 'rating_desc')>{{ __('customer.home.sort_rating') }}</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? 'newest') === 'price_asc')>{{ __('customer.home.sort_price') }}</option>
                    </select>
                    <span class="pointer-events-none absolute right-4 text-muted flex items-center">
                        <x-icons.chevron-down class="w-3.5 h-3.5" />
                    </span>
                </div>

                {{-- <x-ui.button type="submit" class="w-full sm:col-span-2 lg:col-span-1 lg:w-auto">
                    <span>{{ __('customer.home.find_cta') }}</span>
                    <x-icons.arrow-right class="w-3.5 h-3.5" />
                </x-ui.button> --}}
            </form>

            {{-- Venues List --}}
            <section
                x-ref="results"
                :class="{ 'opacity-60 pointer-events-none': loading }"
                class="transition-opacity duration-150"
            >
                @include('customer.partials.venue-results', ['venues' => $venues, 'filters' => $filters])
            </section>

            {{-- Vendor Onboarding CTA (Guests Only) --}}
            @guest
                <section class="border border-border bg-surface p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div class="space-y-2 max-w-xl">
                        <h2 class="text-heading-2 text-ink">
                            {{ __('customer.home.vendor_cta_title') }}
                        </h2>
                        <p class="text-body-s sm:text-body-m text-muted">
                            {{ __('customer.home.vendor_cta_body') }}
                        </p>
                    </div>

                    <x-ui.button :href="route('register', ['role' => 'vendor'])" class="shrink-0">
                        <span>{{ __('customer.home.vendor_cta_button') }}</span>
                        <x-icons.arrow-right class="w-4 h-4" />
                    </x-ui.button>
                </section>
            @endguest
        </div>
    </div>
</x-app-layout>
