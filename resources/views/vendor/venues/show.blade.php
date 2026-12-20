@php
    $openLabel = substr($venue->open_time, 0, 5);
    $closeLabel = substr($venue->close_time, 0, 5);
    $addressDisplay = $venue->fullAddress();
    $totalCourts = $venue->courts->count();
    $activeCourts = $venue->courts->where('is_active', true)->count();
@endphp

<x-app-layout :title="__('vendor.venue_detail.page_title', ['name' => $venue->name])">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <x-ui.back-link :href="route('vendor.venues.index')" :label="__('vendor.tabs.venues')" />

            <div class="mt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3 min-w-0">
                    <h1 class="text-heading-1 sm:text-display-m text-ink truncate">
                        {{ $venue->name }}
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <x-ui.button variant="secondary" :href="route('vendor.venues.edit', $venue)">
                        <x-icons.pen class="w-3.5 h-3.5" />
                        <span>{{ __('vendor.venue_detail.edit_venue') }}</span>
                    </x-ui.button>

                    <x-ui.button :href="route('vendor.venues.courts.create', $venue)">
                        <x-icons.plus class="w-3.5 h-3.5" />
                        <span>{{ __('vendor.venue_detail.add_court') }}</span>
                    </x-ui.button>
                </div>
            </div>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        <section class="border border-border bg-canvas grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-border">
            {{-- Col 1: Sport --}}
            <div class="px-5 py-4 min-w-0">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.sport :icon="$venue->sportCategory?->icon" class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('vendor.venue_detail.sport_label') }}</span>
                </p>
                <p class="text-body-s font-medium text-ink mt-1">
                    {{ $venue->sportCategory?->name ?? '—' }}
                </p>
            </div>

            {{-- Col 2: Location --}}
            <div class="px-5 py-4 min-w-0">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('vendor.venue_detail.location_label') }}</span>
                </p>
                <p class="text-body-s font-medium text-ink mt-1">{{ $addressDisplay }}</p>
            </div>

            {{-- Col 3: Operating Hours --}}
            <div class="px-5 py-4 min-w-0">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('vendor.venue_detail.operating_hours_label') }}</span>
                </p>
                <p class="text-body-s font-medium text-ink mt-1 tabular-nums">
                    {{ __('vendor.venue_detail.open_daily', ['open' => $openLabel, 'close' => $closeLabel]) }}
                </p>
            </div>
        </section>

        @if ($venue->description)
            <div class="max-w-3xl">
                <p class="text-body-m text-muted leading-relaxed whitespace-pre-line">{{ $venue->description }}</p>
            </div>
        @endif

        {{-- Courts Section --}}
        <section class="space-y-4">
            <div class="flex items-baseline justify-between gap-4">
                <h2 class="text-heading-2 text-ink">{{ __('vendor.venue_detail.courts_heading') }}</h2>
                @if ($totalCourts > 0)
                    <p class="text-body-s text-muted tabular-nums">
                        {{ __('vendor.venue_detail.courts_summary', ['total' => $totalCourts, 'active' => $activeCourts]) }}
                    </p>
                @endif
            </div>

            @if ($venue->courts->isEmpty())
                <div class="border border-border bg-canvas py-12">
                    <x-ui.empty-state
                        :title="__('vendor.venue_detail.empty_courts_title')"
                        :body="__('vendor.venue_detail.empty_courts_body')"
                        icon="court-sport"
                    >
                        <x-slot:actions>
                            <x-ui.button :href="route('vendor.venues.courts.create', $venue)">
                                <x-icons.plus class="w-3.5 h-3.5" />
                                <span>{{ __('vendor.venue_detail.add_court') }}</span>
                            </x-ui.button>
                        </x-slot:actions>
                    </x-ui.empty-state>
                </div>
            @else
                <div class="border border-border bg-canvas overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left border-collapse">
                        <thead>
                            <tr class="border-b border-border bg-surface text-caption uppercase tracking-[0.06em] text-muted">
                                <th scope="col" class="px-5 py-3 font-medium">{{ __('vendor.venue_detail.col_court') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium">{{ __('vendor.venue_detail.col_surface') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium text-right">{{ __('vendor.venue_detail.col_price') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium">{{ __('vendor.venue_detail.col_status') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium w-28"><span class="sr-only">{{ __('nav.common.edit') }}</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($venue->courts as $court)
                                <tr class="hover:bg-surface/60 transition-colors duration-150">
                                    <td class="px-5 py-3.5 align-middle">
                                        <p class="text-label text-ink">{{ $court->name }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 align-middle text-body-s text-muted">
                                        {{ $court->surface_type ?: '—' }}
                                    </td>
                                    <td class="px-5 py-3.5 align-middle text-right text-label text-ink tabular-nums whitespace-nowrap">
                                        Rp{{ number_format((int) $court->price_per_hour, 0, ',', '.') }} {{ __('nav.common.per_hour_slash') }}
                                    </td>
                                    <td class="px-5 py-3.5 align-middle whitespace-nowrap">
                                        <x-ui.badge :status="$court->is_active ? 'active' : 'inactive'" />
                                    </td>
                                    <td class="px-5 py-3.5 align-middle">
                                        <div class="flex items-center justify-end gap-1">
                                            <x-ui.icon-button
                                                :href="route('vendor.venues.courts.edit', [$venue, $court])"
                                                :label="__('vendor.venue_detail.edit_court_aria', ['name' => $court->name])"
                                            >
                                                <x-icons.pen class="w-3.5 h-3.5" />
                                            </x-ui.icon-button>

                                            <form
                                                method="POST"
                                                action="{{ route('vendor.venues.courts.destroy', [$venue, $court]) }}"
                                                onsubmit="return confirm(@js(__('vendor.venue_detail.delete_court_confirm', ['name' => $court->name])))"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <x-ui.icon-button
                                                    type="submit"
                                                    variant="danger"
                                                    :label="__('vendor.venue_detail.delete_court_aria', ['name' => $court->name])"
                                                >
                                                    <x-icons.trash class="w-3.5 h-3.5" />
                                                </x-ui.icon-button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
