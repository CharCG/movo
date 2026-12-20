@php
    $hasFilters = collect($filters)->except('sort')->filter()->isNotEmpty() || ($filters['sort'] ?? 'newest') !== 'newest';
    $dateQuery = ! empty($filters['date']) ? ['date' => $filters['date']] : [];
@endphp

<div class="space-y-6">
    {{-- Results Meta Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-border">
        <p class="text-label text-muted tabular-nums">
            {{ trans_choice('customer.home.results_count', $venues->total(), ['count' => $venues->total()]) }}
            @if (! empty($filters['city']))
                {{ __('customer.home.results_in_city', ['city' => $filters['city']]) }}
            @endif
        </p>

        @if ($hasFilters)
            <x-ui.text-link :href="route('home')" variant="secondary">
                {{ __('customer.home.clear_filters') }}
            </x-ui.text-link>
        @endif
    </div>

    {{-- Venue Grid --}}
    @if ($venues->isEmpty())
        <div class="border border-border bg-canvas py-12">
            <x-ui.empty-state
                :title="$hasFilters ? __('customer.home.empty_filtered_title') : __('customer.home.empty_title')"
                :body="$hasFilters ? __('customer.home.empty_filtered_body') : __('customer.home.empty_body')"
                :icon="$hasFilters ? 'magnifying-glass' : 'calendar'"
            />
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
