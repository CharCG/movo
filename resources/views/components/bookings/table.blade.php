@props([
    'bookings',
    'showRoute' => 'vendor.bookings.show',
    'emptyTitle' => null,
    'emptyBody' => null,
])

@php
    $resolvedEmptyTitle = $emptyTitle ?? __('vendor.bookings.empty_title');
    $resolvedEmptyBody = $emptyBody ?? __('vendor.bookings.empty_body');
@endphp

@if ($bookings->isEmpty())
    <div {{ $attributes->merge(['class' => 'border border-border bg-canvas py-12']) }}>
        <x-ui.empty-state
            :title="$resolvedEmptyTitle"
            :body="$resolvedEmptyBody"
            icon="calendar"
        />
    </div>
@else
    <div {{ $attributes->merge(['class' => 'border border-border bg-canvas overflow-x-auto']) }}>
        <table class="w-full min-w-[760px] text-left border-collapse">
            <thead>
                <tr class="border-b border-border bg-surface text-caption uppercase tracking-[0.06em] text-muted">
                    <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('vendor.bookings.col_booking') }}</th>
                    <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('vendor.bookings.col_customer') }}</th>
                    <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('vendor.bookings.col_court') }}</th>
                    <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('vendor.bookings.col_date_time') }}</th>
                    <th scope="col" class="px-5 py-3 font-medium text-right whitespace-nowrap">{{ __('vendor.bookings.col_total') }}</th>
                    <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('vendor.bookings.col_status') }}</th>
                    <th scope="col" class="w-10 px-4 py-3"><span class="sr-only">{{ __('nav.common.edit') }}</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach ($bookings as $booking)
                    @php
                        $href = route($showRoute, $booking);
                        $slotCount = max(1, $booking->slots->count());
                        $timeSummary = $booking->timeRangeLabel();
                        $dateFormatted = $booking->booking_date->copy()->locale(app()->getLocale())->isoFormat('ddd, D MMM YYYY');
                    @endphp
                    <tr
                        onclick="window.location=@js($href)"
                        class="group cursor-pointer hover:bg-surface transition-colors duration-150"
                    >
                        <td class="px-5 py-4 align-middle whitespace-nowrap">
                            <a
                                href="{{ $href }}"
                                onclick="event.stopPropagation()"
                                class="text-label font-mono tabular-nums text-ink group-hover:text-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                            >
                                {{ $booking->booking_code }}
                            </a>
                        </td>
                        <td class="px-5 py-4 align-middle">
                            <p class="text-label text-ink truncate max-w-[200px]">{{ $booking->user?->name ?? __('nav.common.customer_fallback') }}</p>
                        </td>
                        <td class="px-5 py-4 align-middle">
                            <p class="text-label text-ink truncate max-w-[200px]">{{ $booking->court?->name }}</p>
                            @if ($booking->court?->venue?->name)
                                <p class="text-caption text-muted truncate max-w-[200px]">{{ $booking->court->venue->name }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-middle whitespace-nowrap tabular-nums">
                            <p class="text-body-s text-ink">{{ $dateFormatted }}</p>
                            <p class="text-caption text-muted">
                                @if ($timeSummary !== '')
                                    {{ $timeSummary }} ({{ __('vendor.bookings.duration_hours', ['count' => $slotCount]) }})
                                @else
                                    {{ __('vendor.bookings.duration_hours', ['count' => $slotCount]) }}
                                @endif
                            </p>
                        </td>
                        <td class="px-5 py-4 align-middle text-right whitespace-nowrap tabular-nums">
                            <span class="text-label text-ink">
                                Rp{{ number_format((int) $booking->total_price, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-5 py-4 align-middle whitespace-nowrap">
                            <x-ui.badge :status="$booking->status" />
                        </td>
                        <td class="px-4 py-4 align-middle text-right">
                            <x-icons.chevron-right class="w-4 h-4 text-muted group-hover:text-ink transition-colors duration-150 ml-auto" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
