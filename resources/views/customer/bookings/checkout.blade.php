@php
    $court = $booking->court;
    $venue = $court?->venue;
    $sportName = $venue?->sportCategory?->name;
    $sportIcon = $venue?->sportCategory?->icon;
    $coverUrl = $booking->coverUrl();
    $timeSummary = $booking->timeRangeLabel();
    $dateLabel = $booking->formattedDateLabel();

    $slotCount = max(1, $booking->slots->count());
    $unitPrice = (int) ($court?->price_per_hour ?? ($booking->total_price / $slotCount));
    $unitPriceFormatted = 'Rp'.number_format($unitPrice, 0, ',', '.');
    $totalFormatted = 'Rp'.number_format((int) $booking->total_price, 0, ',', '.');

    $addressDisplay = $venue?->fullAddress();

    $expiresIso = $booking->expires_at?->toIso8601String();
    $initialSeconds = $booking->expires_at ? max(0, (int) now()->diffInSeconds($booking->expires_at, false)) : 0;
    $initialCountdown = sprintf('%02d:%02d', intdiv($initialSeconds, 60), $initialSeconds % 60);

    $checkoutConfig = [
        'payUrl' => route('customer.checkout.pay', $booking),
        'syncUrl' => route('customer.checkout.sync', $booking),
        'detailUrl' => route('customer.bookings.show', $booking),
        'csrf' => csrf_token(),
        'initialSnapToken' => $snapToken,
        'expiresAt' => $expiresIso,
        'i18n' => [
            'tokenError' => __('customer.checkout.token_error'),
            'popupClosed' => __('customer.checkout.popup_closed'),
            'pendingNotice' => __('customer.checkout.payment_pending_notice'),
            'failedNotice' => __('customer.checkout.payment_failed_notice'),
            'holdBanner' => __('customer.checkout.hold_banner'),
        ],
    ];
@endphp

<x-app-layout :title="__('customer.checkout.page_title')">
    @if ($midtransConfigured)
        <script src="{{ $midtransSnapUrl }}" data-client-key="{{ $midtransClientKey }}" defer></script>
    @endif

    <div
        x-data="{
            config: @js($checkoutConfig),
            snapToken: @js($snapToken),
            paying: false,
            errorMessage: null,
            statusMessage: null,
            countdownLabel: @js(__('customer.checkout.hold_banner', ['time' => $initialCountdown])),
            expired: false,
            timerId: null,
            init() {
                if (this.config.expiresAt) {
                    this.updateCountdown();
                    this.timerId = setInterval(() => this.updateCountdown(), 1000);
                }
            },
            updateCountdown() {
                const diff = Math.floor((new Date(this.config.expiresAt).getTime() - Date.now()) / 1000);
                if (diff <= 0) {
                    this.expired = true;
                    this.countdownLabel = this.config.i18n.holdBanner.replace(':time', '00:00');
                    if (this.timerId) clearInterval(this.timerId);
                    window.location.href = this.config.detailUrl;
                    return;
                }
                const mins = String(Math.floor(diff / 60)).padStart(2, '0');
                const secs = String(diff % 60).padStart(2, '0');
                this.countdownLabel = this.config.i18n.holdBanner.replace(':time', mins + ':' + secs);
            },
            async startPayment() {
                if (this.paying || this.expired) return;
                this.paying = true;
                this.errorMessage = null;
                this.statusMessage = null;

                try {
                    const res = await fetch(this.config.payUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.config.csrf,
                        },
                        body: JSON.stringify({}),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                            return;
                        }
                        throw new Error(data.message || this.config.i18n.tokenError);
                    }

                    this.snapToken = data.snap_token;

                    if (window.snap && typeof window.snap.pay === 'function') {
                        window.snap.pay(this.snapToken, {
                            onSuccess: async () => {
                                await this.syncPayment(true);
                            },
                            onPending: async () => {
                                this.statusMessage = this.config.i18n.pendingNotice;
                                await this.syncPayment(false);
                            },
                            onError: () => {
                                this.errorMessage = this.config.i18n.failedNotice;
                            },
                            onClose: () => {
                                if (!this.statusMessage && !this.errorMessage) {
                                    this.statusMessage = this.config.i18n.popupClosed;
                                }
                            },
                        });
                    } else if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        this.errorMessage = this.config.i18n.tokenError;
                    }
                } catch (e) {
                    this.errorMessage = e.message || this.config.i18n.tokenError;
                } finally {
                    this.paying = false;
                }
            },
            async syncPayment(redirectOnSuccess = false) {
                try {
                    const res = await fetch(this.config.syncUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.config.csrf,
                        },
                        body: JSON.stringify({}),
                    });

                    const data = await res.json();
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }

                    if (redirectOnSuccess && data.status === 'paid') {
                        window.location.href = this.config.detailUrl;
                    }
                } catch (e) {
                    // Webhook handles background confirmation if sync call fails.
                }
            }
        }"
        class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12"
    >
        <div class="max-w-2xl mx-auto space-y-8">
            <div>
                <x-ui.back-link :href="route('customer.bookings.index')" :label="__('customer.checkout.back')" />

                <h1 class="mt-2 text-heading-1 sm:text-display-m text-ink">
                    {{ __('customer.checkout.heading') }}
                </h1>
            </div>

            {{-- Hold Banner --}}
            @if ($booking->expires_at)
                <div class="border border-warning/30 border-l-2 border-l-warning bg-warning-surface text-warning px-4 py-3 flex items-center gap-3 text-body-s font-medium tabular-nums">
                    <x-icons.hourglass-half class="w-4 h-4 shrink-0" />
                    <span x-text="countdownLabel">{{ __('customer.checkout.hold_banner', ['time' => $initialCountdown]) }}</span>
                </div>
            @endif

            @if (session('error'))
                <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
            @endif

            @if (session('warning'))
                <x-ui.alert tone="warning" dismissible>{{ session('warning') }}</x-ui.alert>
            @endif

            {{-- Booking Summary & Payment Card --}}
            <div class="border border-border bg-canvas flex flex-col divide-y divide-border">
                {{-- Header --}}
                <div class="p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-5">
                    <div class="relative w-full sm:w-44 h-44 sm:h-28 border border-border bg-surface overflow-hidden shrink-0">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="{{ $venue?->name ?? $court?->name }}" class="w-full h-full object-cover" />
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

                    <div class="min-w-0 flex-1">
                        <p class="text-heading-2 text-ink truncate">
                            {{ $court?->name }}
                        </p>

                        @if ($venue?->name)
                            <p class="text-body-s text-muted truncate mt-0.5">{{ $venue->name }}</p>
                        @endif
                    </div>
                </div>

                {{-- Location --}}
                @if ($addressDisplay)
                    <div class="px-6 sm:px-8 py-4 sm:py-5">
                        <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                            <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                            <span>{{ __('customer.detail.location_label') }}</span>
                        </p>
                        <p class="text-body-s sm:text-body-m font-medium text-ink mt-1">{{ $addressDisplay }}</p>
                    </div>
                @endif

                {{-- Date & Time --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-border">
                    <div class="px-6 sm:px-8 py-4 sm:py-5">
                        <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                            <x-icons.calendar class="w-3.5 h-3.5 shrink-0" />
                            <span>{{ __('customer.detail.date_label') }}</span>
                        </p>
                        <p class="text-body-m font-semibold text-ink mt-1 tabular-nums">{{ $dateLabel }}</p>
                    </div>

                    <div class="px-6 sm:px-8 py-4 sm:py-5">
                        <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                            <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                            <span>{{ __('customer.detail.time_duration_label') }}</span>
                        </p>
                        <p class="text-body-m font-semibold text-ink mt-1 tabular-nums">
                            @if ($timeSummary !== '')
                                {{ $timeSummary }} ({{ trans_choice('customer.detail.duration_hours', $slotCount, ['count' => $slotCount]) }})
                            @else
                                —
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Price & Payment Actions --}}
                <div class="px-6 sm:px-8 py-5 sm:py-6 flex flex-col gap-5">
                    <div class="space-y-3">
                        <x-ui.summary-row :label="__('customer.checkout.booking_code')" :value="$booking->booking_code" />
                        <x-ui.summary-row
                            :label="trans_choice('customer.checkout.hours_line', $slotCount, ['price' => $unitPriceFormatted, 'count' => $slotCount])"
                            :value="$totalFormatted"
                        />
                        <x-ui.summary-row :label="__('customer.checkout.total_to_pay')" :value="$totalFormatted" :emphasis="true" />
                    </div>

                    <template x-if="errorMessage">
                        <x-ui.alert tone="danger">
                            <span x-text="errorMessage"></span>
                        </x-ui.alert>
                    </template>

                    <template x-if="statusMessage">
                        <x-ui.alert tone="info">
                            <span x-text="statusMessage"></span>
                        </x-ui.alert>
                    </template>

                    <div class="space-y-3 pt-2">
                        <x-ui.button
                            type="button"
                            size="lg"
                            class="w-full tabular-nums"
                            @click="startPayment()"
                            x-bind:disabled="paying || expired"
                        >
                            <span x-show="!paying">{{ __('customer.checkout.pay_now_cta', ['amount' => $totalFormatted]) }}</span>
                            <span x-show="paying" x-cloak class="inline-flex items-center gap-2">
                                <x-icons.circle-notch class="w-4 h-4 animate-spin" />
                                <span>{{ __('customer.checkout.paying_cta') }}</span>
                            </span>
                        </x-ui.button>

                        <form
                            method="POST"
                            action="{{ route('customer.bookings.cancel', $booking) }}"
                            onsubmit="return confirm(@js(__('customer.checkout.cancel_confirm')))"
                        >
                            @csrf
                            <x-ui.button type="submit" variant="ghost" class="w-full">
                                {{ __('customer.checkout.cancel_booking') }}
                            </x-ui.button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
