@php
    $openLabel = substr($venue->open_time, 0, 5);
    $closeLabel = substr($venue->close_time, 0, 5);
    $addressDisplay = $venue->fullAddress();
    $totalCourts = $venue->courts->count();
    $activeCourts = $venue->courts->where('is_active', true)->count();
@endphp

<x-app-layout :title="__('admin.venues.detail_page_title', ['name' => $venue->name])">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <x-ui.back-link :href="route('admin.venues.index')" :label="__('admin.tabs.venues')" />

            <div class="mt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3 min-w-0">
                    <h1 class="text-heading-1 sm:text-display-m text-ink truncate">
                        {{ $venue->name }}
                    </h1>
                    <x-ui.badge :status="$venue->is_active ? 'active' : 'inactive'" size="md" />
                </div>

                <form method="POST" action="{{ route('admin.venues.update', $venue) }}" class="shrink-0">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_active" value="{{ $venue->is_active ? '0' : '1' }}" />
                    <x-ui.button type="submit" :variant="$venue->is_active ? 'secondary' : 'primary'">
                        {{ $venue->is_active ? __('admin.venues.deactivate') : __('admin.venues.activate') }}
                    </x-ui.button>
                </form>
            </div>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        <section class="border border-border bg-canvas grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-border">
            <div class="px-5 py-4 min-w-0">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.sport :icon="$venue->sportCategory?->icon" class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('vendor.venue_detail.sport_label') }}</span>
                </p>
                <p class="text-body-s font-medium text-ink mt-1">
                    {{ $venue->sportCategory?->name ?? '—' }}
                </p>
            </div>

            <div class="px-5 py-4 min-w-0">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('vendor.venue_detail.location_label') }}</span>
                </p>
                <p class="text-body-s font-medium text-ink mt-1">{{ $addressDisplay }}</p>
            </div>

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

        @if ($venue->vendor)
            <section class="border border-border bg-canvas px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.user class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('admin.venues.col_vendor') }}</span>
                </p>
                <p class="text-body-s text-ink tabular-nums">
                    <span class="font-medium">{{ $venue->vendor->name }}</span>
                    @if ($venue->vendor->email)
                        <span class="text-muted ml-2">{{ $venue->vendor->email }}</span>
                    @endif
                    @if ($venue->vendor->phone)
                        <span class="text-muted ml-2">({{ $venue->vendor->phone }})</span>
                    @endif
                </p>
            </section>
        @endif

        @if ($venue->description)
            <div class="max-w-3xl">
                <p class="text-body-m text-muted leading-relaxed whitespace-pre-line">{{ $venue->description }}</p>
            </div>
        @endif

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
                        icon="court-sport"
                    />
                </div>
            @else
                <div class="border border-border bg-canvas overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left border-collapse">
                        <thead>
                            <tr class="border-b border-border bg-surface text-caption uppercase tracking-[0.06em] text-muted">
                                <th scope="col" class="px-5 py-3 font-medium">{{ __('vendor.venue_detail.col_court') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium">{{ __('vendor.venue_detail.col_surface') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium text-right">{{ __('vendor.venue_detail.col_price') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium">{{ __('vendor.venue_detail.col_status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($venue->courts as $court)
                                <tr>
                                    <td class="px-5 py-3.5 align-middle text-label text-ink">{{ $court->name }}</td>
                                    <td class="px-5 py-3.5 align-middle text-body-s text-muted">{{ $court->surface_type ?: '—' }}</td>
                                    <td class="px-5 py-3.5 align-middle text-right text-label text-ink tabular-nums whitespace-nowrap">
                                        Rp{{ number_format((int) $court->price_per_hour, 0, ',', '.') }} {{ __('nav.common.per_hour_slash') }}
                                    </td>
                                    <td class="px-5 py-3.5 align-middle whitespace-nowrap">
                                        <x-ui.badge :status="$court->is_active ? 'active' : 'inactive'" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="border border-danger/40 bg-canvas p-6 sm:p-8 space-y-4">
            <div>
                <h2 class="text-heading-3 text-ink">{{ __('vendor.venue_form.danger_heading') }}</h2>
                <p class="text-body-s text-muted mt-1">{{ __('vendor.venue_form.danger_body') }}</p>
            </div>

            <form
                method="POST"
                action="{{ route('admin.venues.destroy', $venue) }}"
                onsubmit="return confirm(@js(__('vendor.venue_form.delete_confirm', ['name' => $venue->name])))"
            >
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="danger">
                    <x-icons.trash class="w-3.5 h-3.5" />
                    <span>{{ __('vendor.venue_form.delete_cta') }}</span>
                </x-ui.button>
            </form>
        </div>
    </div>
</x-app-layout>
