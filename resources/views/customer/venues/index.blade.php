@php
    $hasFilters = collect($filters)->except('sort')->filter()->isNotEmpty() || ($filters['sort'] ?? 'newest') !== 'newest';
    $dateQuery = ! empty($filters['date']) ? ['date' => $filters['date']] : [];
@endphp

<x-app-layout title="Find Venues — Movo">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-10 space-y-6">
        <div>
            <h1 class="font-display text-heading-1 text-primary">Find a venue</h1>
            <p class="text-body-m text-secondary mt-1">
                Filter by sport and city, then pick a venue to see open court hours.
            </p>
        </div>

        {{-- Filter Bar --}}
        <form
            method="GET"
            action="{{ route('venues.index') }}"
            class="rounded-xl bg-canvas border border-subtle p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr_auto] gap-3.5 items-end"
        >
            @if (! empty($filters['date']))
                <input type="hidden" name="date" value="{{ $filters['date'] }}" />
            @endif

            <x-ui.input
                name="q"
                label="Search"
                :value="$filters['q']"
                placeholder="Venue or city name"
            />

            <x-ui.select name="sport" label="Sport">
                <option value="">All sports</option>
                @foreach ($sportCategories as $category)
                    <option value="{{ $category->slug }}" @selected($filters['sport'] === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="city" label="City">
                <option value="">All cities</option>
                @foreach ($cities as $cityName)
                    <option value="{{ $cityName }}" @selected($filters['city'] === $cityName)>
                        {{ $cityName }}
                    </option>
                @endforeach
            </x-ui.select>

            <x-ui.select name="sort" label="Sort by">
                <option value="newest" @selected($filters['sort'] === 'newest')>Newest</option>
                <option value="rating_desc" @selected($filters['sort'] === 'rating_desc')>Highest rating</option>
                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Lowest price</option>
            </x-ui.select>

            <x-ui.button type="submit" class="w-full lg:w-auto">
                Apply
            </x-ui.button>
        </form>

        {{-- Results meta bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-label-m text-primary">
                {{ $venues->total() }} {{ Str::plural('venue', $venues->total()) }} found
                @if (! empty($filters['city']))
                    in {{ $filters['city'] }}
                @endif
            </p>

            @if ($hasFilters)
                <x-ui.text-link :href="route('venues.index')">
                    Clear filters
                </x-ui.text-link>
            @endif
        </div>

        {{-- Venue Grid --}}
        @if ($venues->isEmpty())
            <div class="rounded-xl border border-subtle bg-canvas py-12">
                <x-ui.empty-state
                    title="No matching venues"
                    body="Try adjusting your sport, city, or search keyword."
                    icon="magnifying-glass"
                >
                    <x-slot:actions>
                        <x-ui.button variant="secondary" :href="route('venues.index')">
                            Reset filters
                        </x-ui.button>
                    </x-slot:actions>
                </x-ui.empty-state>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($venues as $venue)
                    <x-cards.venue-card
                        :venue="$venue"
                        :href="route('venues.show', ['venue' => $venue, ...$dateQuery])"
                    />
                @endforeach
            </div>

            <div class="flex justify-center pt-4">
                <x-ui.pagination :paginator="$venues" />
            </div>
        @endif
    </div>
</x-app-layout>
