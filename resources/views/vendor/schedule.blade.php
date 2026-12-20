@php
    use App\Enums\BookingStatus;
@endphp

<x-app-layout :title="__('vendor.schedule.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('vendor.schedule.heading') }}</h1>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-vendor.tabs />

        @if (! $activeVenue)
            <div class="border border-border bg-canvas py-12">
                <x-ui.empty-state
                    :title="__('vendor.schedule.no_venue_title')"
                    :body="__('vendor.schedule.no_venue_body')"
                    icon="store"
                >
                    <x-slot:actions>
                        <x-ui.button :href="route('vendor.venues.create')">
                            <x-icons.plus class="w-3.5 h-3.5" />
                            <span>{{ __('vendor.schedule.add_venue') }}</span>
                        </x-ui.button>
                    </x-slot:actions>
                </x-ui.empty-state>
            </div>
        @else
            {{-- Controls: Legend & 7-Day Selector --}}
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="flex flex-wrap items-center gap-5 text-caption text-muted">
                    <span class="inline-flex items-center gap-2">
                        <span class="size-3.5 border border-border-strong bg-canvas inline-block"></span>
                        <span>{{ __('vendor.schedule.legend_open') }}</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="size-3.5 bg-accent inline-block"></span>
                        <span>{{ __('vendor.schedule.legend_paid') }}</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="size-3.5 border border-warning/40 bg-warning-surface inline-block"></span>
                        <span>{{ __('vendor.schedule.legend_pending') }}</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="size-3.5 border border-border bg-surface inline-block"></span>
                        <span>{{ __('vendor.schedule.legend_outside') }}</span>
                    </span>
                </div>

                <div class="grid grid-cols-7 border border-border divide-x divide-border bg-canvas w-full lg:w-[448px] shrink-0">
                    @foreach ($days as $d)
                        <x-ui.day-chip
                            :href="route('vendor.schedule', ['date' => $d['value']])"
                            :day="$d['day']"
                            :date="$d['date']"
                            :selected="$selectedDate === $d['value']"
                            :today="$d['is_today']"
                        />
                    @endforeach
                </div>
            </div>

            {{-- Hourly Schedule Matrix --}}
            @if ($courts->isEmpty())
                <div class="border border-border bg-canvas py-12">
                    <x-ui.empty-state
                        :title="__('vendor.schedule.no_courts_title')"
                        :body="__('vendor.schedule.no_courts_body')"
                        icon="court-sport"
                    >
                        <x-slot:actions>
                            <x-ui.button :href="route('vendor.venues.courts.create', $activeVenue)">
                                <x-icons.plus class="w-3.5 h-3.5" />
                                <span>{{ __('vendor.schedule.add_court') }}</span>
                            </x-ui.button>
                        </x-slot:actions>
                    </x-ui.empty-state>
                </div>
            @else
                <div class="border border-border bg-canvas overflow-x-auto">
                    <table class="w-full min-w-[960px] border-collapse">
                        <thead>
                            <tr class="border-b border-border bg-surface">
                                <th scope="col" class="sticky left-0 z-10 bg-surface px-5 py-3 text-left text-caption uppercase tracking-[0.06em] text-muted font-medium min-w-[220px] border-r border-border">
                                    {{ __('vendor.schedule.col_court') }}
                                </th>
                                @foreach ($hours as $hour)
                                    <th scope="col" class="px-1.5 py-3 text-center text-caption font-medium text-muted tabular-nums min-w-[60px]">
                                        {{ $hour }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($courts as $court)
                                <tr>
                                    <td class="sticky left-0 z-10 bg-canvas px-5 py-4 align-middle border-r border-border">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="text-label text-ink truncate">{{ $court->name }}</p>
                                            @if (! $court->is_active)
                                                <x-ui.badge status="inactive" />
                                            @endif
                                        </div>
                                        <p class="text-caption text-muted truncate mt-0.5 tabular-nums">
                                            Rp{{ number_format((int) $court->price_per_hour, 0, ',', '.') }} {{ __('nav.common.per_hour_slash') }}@if ($court->surface_type) ({{ $court->surface_type }})@endif
                                        </p>
                                    </td>

                                    @foreach ($hours as $hour)
                                        @php
                                            $booking = $slotMatrix[$court->id][$hour] ?? null;
                                            $isPaid = $booking && $booking->status === BookingStatus::Paid;
                                            $isPending = $booking && $booking->status === BookingStatus::Pending;
                                        @endphp
                                        <td class="p-1.5 align-middle">
                                            @if ($booking)
                                                @php
                                                    $statusLabel = $isPaid ? __('nav.status.paid') : __('nav.status.pending');
                                                    $cellClass = $isPaid
                                                        ? 'bg-accent border-accent text-canvas hover:bg-accent-hover'
                                                        : 'bg-warning-surface border-warning/40 text-warning hover:border-warning';
                                                    $ariaText = __('vendor.schedule.booked_slot_aria', [
                                                        'court' => $court->name,
                                                        'time' => $hour,
                                                        'code' => $booking->booking_code,
                                                        'status' => $statusLabel,
                                                    ]);
                                                @endphp
                                                <a
                                                    href="{{ route('vendor.bookings.show', $booking) }}"
                                                    title="{{ $booking->booking_code }} — {{ $booking->user?->name ?? __('nav.common.customer_fallback') }} ({{ $statusLabel }})"
                                                    aria-label="{{ $ariaText }}"
                                                    class="block h-10 w-full border transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent {{ $cellClass }}"
                                                ></a>
                                            @elseif (! $court->is_active)
                                                <div
                                                    aria-label="{{ $court->name }} {{ $hour }} — {{ __('nav.status.inactive') }}"
                                                    class="h-10 w-full border border-border bg-surface"
                                                ></div>
                                            @else
                                                <div
                                                    aria-label="{{ __('vendor.schedule.open_slot_aria', ['court' => $court->name, 'time' => $hour]) }}"
                                                    class="h-10 w-full border border-border bg-canvas"
                                                ></div>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
