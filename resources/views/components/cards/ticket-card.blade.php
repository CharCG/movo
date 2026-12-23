@props([
    'booking',
    'variant' => 'customer',
])

@php
    use App\Enums\BookingStatus;

    $isVendor = $variant === 'vendor';
    $isManagement = in_array($variant, ['vendor', 'admin'], true);
    $court = $booking->court;
    $venue = $court?->venue;
    $sportName = $venue?->sportCategory?->name;
    $sportIcon = $venue?->sportCategory?->icon;
    $coverUrl = $booking->coverUrl();
    $dateLabel = $booking->formattedDateLabel();
    $timeSummary = $booking->timeRangeLabel();

    $slotCount = max(1, $booking->slots->count());
    $unitPrice = (int) ($court?->price_per_hour ?? ($booking->total_price / $slotCount));
    $unitPriceFormatted = 'Rp'.number_format($unitPrice, 0, ',', '.');
    $totalFormatted = 'Rp'.number_format((int) $booking->total_price, 0, ',', '.');
    $addressFull = $venue?->fullAddress();
    $payment = $booking->latestPayment;

    $contactPhoneRaw = $isVendor ? ($booking->user?->phone ?? '') : ($venue?->vendor?->phone ?? '');
    $rawPhone = preg_replace('/\D+/', '', (string) $contactPhoneRaw);
    if ($rawPhone !== '' && str_starts_with($rawPhone, '0')) {
        $rawPhone = '62'.substr($rawPhone, 1);
    }
    $waUrl = $rawPhone !== '' ? "https://wa.me/{$rawPhone}" : null;
@endphp

<section
    x-data="{
        copied: false,
        downloading: false,
        async copyCode() {
            try {
                await navigator.clipboard.writeText(@js($booking->booking_code));
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            } catch {}
        },
        async downloadInvoice() {
            if (this.downloading || typeof window.downloadTicketPng !== 'function') return;
            this.downloading = true;
            try {
                await window.downloadTicketPng($refs.ticket, @js('invoice-'.$booking->booking_code.'.png'));
            } finally {
                this.downloading = false;
            }
        }
    }"
    x-ref="ticket"
    {{ $attributes->merge([
        'class' => 'border border-border bg-canvas flex flex-col md:flex-row',
    ]) }}
>
    {{-- Main Left Stub --}}
    <div class="flex-1 flex flex-col min-w-0 divide-y divide-border">
        {{-- Header --}}
        <div class="p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="relative w-full sm:w-44 h-44 sm:h-28 border border-border bg-surface overflow-hidden shrink-0">
                @if ($coverUrl)
                    <img src="{{ $coverUrl }}" alt="{{ $venue?->name ?? $court?->name }}" crossorigin="anonymous" class="w-full h-full object-cover" />
                @else
                    <div class="w-full h-full flex items-center justify-center text-muted">
                        <x-icons.sport :icon="$sportIcon" class="w-6 h-6 opacity-40" />
                    </div>
                @endif

                @if ($sportName)
                    <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 bg-canvas text-caption text-ink">
                        <x-icons.sport :icon="$sportIcon" class="w-3 h-3 text-muted" />
                        <span>{{ $sportName }}</span>
                    </span>
                @endif
            </div>

            <div class="min-w-0 flex-1 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-heading-2 text-ink truncate">
                        {{ $court?->name }}
                    </p>

                    @if ($venue?->name)
                        <p class="text-body-s text-muted truncate mt-0.5">{{ $venue->name }}</p>
                    @endif
                </div>

                <x-ui.badge :status="$booking->status" size="md" class="shrink-0" />
            </div>
        </div>

        {{-- Customer (Management Variants: Vendor & Admin) --}}
        @if ($isManagement)
            <div class="px-6 sm:px-8 py-4 sm:py-5">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.user class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('vendor.booking_detail.customer_label') }}</span>
                </p>
                <p class="text-body-m font-medium text-ink mt-1">
                    {{ $booking->user?->name ?? __('nav.common.customer_fallback') }}@if ($booking->user?->phone) <span class="font-normal text-muted tabular-nums">({{ $booking->user->phone }})</span>@endif
                </p>
                @if ($booking->user?->email)
                    <p class="text-body-s text-muted mt-0.5">{{ $booking->user->email }}</p>
                @endif
            </div>
        @endif

        {{-- Location --}}
        @if ($addressFull)
            <div class="px-6 sm:px-8 py-4 sm:py-5">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('customer.detail.location_label') }}</span>
                </p>
                <p class="text-body-s sm:text-body-m font-medium text-ink mt-1">{{ $addressFull }}</p>
            </div>
        @endif

        {{-- Date & Time --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-border">
            <div class="px-6 sm:px-8 py-4 sm:py-5">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.calendar class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('customer.detail.date_label') }}</span>
                </p>
                <p class="text-body-m font-medium text-ink mt-1 tabular-nums">{{ $dateLabel }}</p>
            </div>

            <div class="px-6 sm:px-8 py-4 sm:py-5">
                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                    <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ __('customer.detail.time_duration_label') }}</span>
                </p>
                <p class="text-body-m font-medium text-ink mt-1 tabular-nums">
                    @if ($timeSummary !== '')
                        {{ $timeSummary }} ({{ __('customer.detail.duration_hours', ['count' => $slotCount]) }})
                    @else
                        —
                    @endif
                </p>
            </div>
        </div>

        {{-- Price & Actions --}}
        <div class="px-6 sm:px-8 py-5 sm:py-6 space-y-5 mt-auto">
            <div class="space-y-3">
                <x-ui.summary-row
                    :label="__('customer.checkout.hours_line', ['price' => $unitPriceFormatted, 'count' => $slotCount])"
                    :value="$totalFormatted"
                />

                @if ($payment?->payment_type)
                    <x-ui.summary-row
                        :label="__('customer.detail.payment_method')"
                        :value="strtoupper(str_replace('_', ' ', $payment->payment_type))"
                    />
                @endif

                <x-ui.summary-row
                    :label="__('customer.detail.total_price')"
                    :value="$totalFormatted"
                    :emphasis="true"
                />
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-1" data-no-capture="true">
                @if ($isManagement)
                    @if ($isVendor && $waUrl)
                        <x-ui.button :href="$waUrl" target="_blank" rel="noopener noreferrer">
                            <x-icons.phone class="w-3.5 h-3.5" />
                            <span>{{ __('vendor.booking_detail.chat_customer') }}</span>
                        </x-ui.button>
                    @endif

                    @if ($booking->status === BookingStatus::Paid)
                        <x-ui.button
                            type="button"
                            variant="secondary"
                            @click="downloadInvoice()"
                            x-bind:disabled="downloading"
                        >
                            <x-icons.receipt class="w-3.5 h-3.5" />
                            <span x-show="!downloading">{{ __('customer.detail.download_invoice') }}</span>
                            <span x-show="downloading" x-cloak>{{ __('customer.detail.downloading_invoice') }}</span>
                        </x-ui.button>
                    @endif
                @else
                    @if ($booking->status === BookingStatus::Paid)
                        @if ($waUrl)
                            <x-ui.button :href="$waUrl" target="_blank" rel="noopener noreferrer">
                                <x-icons.phone class="w-3.5 h-3.5" />
                                <span>{{ __('customer.detail.chat_venue') }}</span>
                            </x-ui.button>
                        @endif

                        <x-ui.button
                            type="button"
                            variant="secondary"
                            @click="downloadInvoice()"
                            x-bind:disabled="downloading"
                        >
                            <x-icons.receipt class="w-3.5 h-3.5" />
                            <span x-show="!downloading">{{ __('customer.detail.download_invoice') }}</span>
                            <span x-show="downloading" x-cloak>{{ __('customer.detail.downloading_invoice') }}</span>
                        </x-ui.button>
                    @elseif ($booking->status === BookingStatus::Pending)
                        <x-ui.button :href="route('customer.checkout.show', $booking)">
                            {{ __('customer.detail.complete_payment') }}
                        </x-ui.button>

                        <form
                            method="POST"
                            action="{{ route('customer.bookings.cancel', $booking) }}"
                            onsubmit="return confirm(@js(__('customer.checkout.cancel_confirm')))"
                        >
                            @csrf
                            <x-ui.button type="submit" variant="secondary">
                                {{ __('customer.checkout.cancel_booking') }}
                            </x-ui.button>
                        </form>
                    @elseif ($venue)
                        <x-ui.button :href="route('venues.show', $venue)">
                            <x-icons.repeat class="w-3.5 h-3.5" />
                            <span>{{ __('customer.detail.book_again') }}</span>
                        </x-ui.button>
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Right Ticket Code Stub --}}
    <div class="md:w-72 lg:w-80 shrink-0 border-t md:border-t-0 md:border-l border-dashed border-border-strong bg-surface p-6 sm:p-8 flex flex-col items-center justify-center text-center gap-3">
        <p class="text-caption uppercase tracking-[0.06em] text-muted">
            {{ __('customer.detail.booking_code') }}
        </p>

        <p class="text-heading-2 sm:text-[1.75rem] font-semibold font-mono tracking-[0.04em] tabular-nums text-ink select-all">
            {{ $booking->booking_code }}
        </p>

        <div data-no-capture="true">
            <x-ui.button type="button" variant="secondary" size="sm" @click="copyCode()">
                <x-icons.copy x-show="!copied" class="w-3.5 h-3.5" />
                <span x-text="copied ? @js(__('customer.detail.copied_code')) : @js(__('customer.detail.copy_code'))">{{ __('customer.detail.copy_code') }}</span>
            </x-ui.button>
        </div>
    </div>
</section>
