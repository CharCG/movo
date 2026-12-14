<x-app-layout title="Movo — Book Sports Venues Online">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-8 space-y-10 sm:space-y-12">
        {{-- Hero Banner + Quick Search --}}
        <section class="rounded-xl bg-brand-panel px-6 py-8 sm:px-10 sm:py-12 text-on-brand">
            <div class="max-w-3xl">
                <h1 class="font-display text-heading-1 sm:text-display-l leading-tight">
                    Book a venue in a few taps.
                </h1>
                <p class="mt-2.5 text-body-m sm:text-body-l text-on-brand/90 max-w-2xl">
                    See open court hours live, pay online automatically, and get confirmed right away.
                </p>
            </div>

            <form
                method="GET"
                action="{{ route('venues.index') }}"
                class="mt-6 bg-canvas text-primary rounded-lg p-4 shadow-overlay grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto] gap-3.5 items-end"
            >
                <x-ui.select name="sport" label="Sport">
                    <option value="">All sports</option>
                    @foreach ($sportCategories as $category)
                        <option value="{{ $category->slug }}">{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>

                <x-ui.select name="city" label="City">
                    <option value="">All cities</option>
                    @foreach ($cities as $cityName)
                        <option value="{{ $cityName }}">{{ $cityName }}</option>
                    @endforeach
                </x-ui.select>

                <x-ui.input
                    name="date"
                    type="date"
                    label="Date"
                    value="{{ now()->toDateString() }}"
                    min="{{ now()->toDateString() }}"
                />

                <x-ui.button type="submit" class="w-full lg:w-auto">
                    <span>Search venues</span>
                    <x-icons.magnifying-glass class="w-3.5 h-3.5" />
                </x-ui.button>
            </form>
        </section>

        {{-- Featured Venues --}}
        <section class="space-y-6">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-heading-2 sm:text-heading-1 text-primary">
                        Popular venues on Movo
                    </h2>
                    <p class="text-body-s sm:text-body-m text-secondary mt-1">
                        Active sports venues ready for instant online booking.
                    </p>
                </div>

                <x-ui.text-link :href="route('venues.index')" class="shrink-0">
                    See all venues
                </x-ui.text-link>
            </div>

            @if ($venues->isEmpty())
                <div class="rounded-xl border border-subtle bg-canvas py-10">
                    <x-ui.empty-state
                        title="No venues available yet"
                        body="Check back soon as new sports venues join Movo."
                    />
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($venues as $venue)
                        <x-cards.venue-card :venue="$venue" />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Vendor Onboarding CTA (for Guests & Customers) --}}
        @if (! auth()->check() || auth()->user()->isCustomer())
            <section class="rounded-xl bg-brand-subtle border border-subtle px-6 py-8 sm:px-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="space-y-1.5 max-w-xl">
                    <h2 class="font-display text-heading-2 text-primary">
                        Own a sports venue? Fill your empty hours.
                    </h2>
                    <p class="text-body-s sm:text-body-m text-secondary">
                        List your courts, set hourly prices, and take automated bookings without double-booking.
                    </p>
                </div>

                <x-ui.button :href="route('register', ['role' => 'vendor'])" class="shrink-0">
                    List your venue
                </x-ui.button>
            </section>
        @endif
    </div>
</x-app-layout>
