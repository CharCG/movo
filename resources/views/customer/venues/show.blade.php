@php
    use Illuminate\Support\Facades\Storage;

    $coverUrl = $venue->cover_image
        ? (str_starts_with($venue->cover_image, 'http')
            ? $venue->cover_image
            : Storage::disk(config('filesystems.media_disk', 'public'))->url($venue->cover_image))
        : null;

    $openLabel = substr($venue->open_time, 0, 5);
    $closeLabel = substr($venue->close_time, 0, 5);

    $addressDisplay = $venue->fullAddress();

    $courtsPayload = $venue->courts->map(fn ($court) => [
        'id' => $court->id,
        'name' => $court->name,
        'surface_type' => $court->surface_type,
        'price_per_hour' => (int) $court->price_per_hour,
        'slots_url' => route('venues.courts.slots', ['venue' => $venue, 'court' => $court]),
    ])->values()->all();

    $i18n = [
        'locale' => app()->getLocale() === 'id' ? 'id-ID' : 'en-US',
        'today' => __('nav.common.today'),
        'todayIso' => now()->toDateString(),
        'no_hours' => __('customer.venue_detail.no_hours_selected'),
        'hour_one' => __('nav.common.hour'),
        'hour_many' => __('nav.common.hours'),
        'load_error' => __('customer.venue_detail.load_slots_error'),
    ];
@endphp

<x-app-layout :title="$venue->name.' — Movo'">
    <div
        x-data="{
            activeTab: 'overview',
            courts: @js($courtsPayload),
            selectedCourtId: @js($selectedCourt?->id),
            selectedDate: @js($selectedDate),
            slots: @js($initialSlots),
            selectedStarts: [],
            showDatePicker: false,
            loadingSlots: false,
            slotError: null,
            i18n: @js($i18n),
            get activeCourt() {
                return this.courts.find(c => Number(c.id) === Number(this.selectedCourtId)) || this.courts[0] || null;
            },
            get hourlyPrice() {
                return this.activeCourt ? Number(this.activeCourt.price_per_hour) : 0;
            },
            get sortedSelectedSlots() {
                return this.slots
                    .filter(s => this.selectedStarts.includes(s.start))
                    .sort((a, b) => a.start.localeCompare(b.start));
            },
            get totalPrice() {
                return this.selectedStarts.length * this.hourlyPrice;
            },
            get selectedTimeSummary() {
                const picked = this.sortedSelectedSlots;
                if (!picked.length) return this.i18n.no_hours;
                if (picked.length === 1) return picked[0].start + '–' + picked[0].end;
                let contiguous = true;
                for (let i = 1; i < picked.length; i++) {
                    if (picked[i - 1].end !== picked[i].start) {
                        contiguous = false;
                        break;
                    }
                }
                if (contiguous) return picked[0].start + '–' + picked[picked.length - 1].end;
                return picked.map(s => s.start).join(', ');
            },
            formatRupiah(amount) {
                return 'Rp' + Number(amount || 0).toLocaleString('id-ID');
            },
            formatDateLabel(isoDate) {
                if (!isoDate) return '';
                if (isoDate === this.i18n.todayIso) return this.i18n.today;
                const dt = new Date(isoDate + 'T00:00:00');
                return dt.toLocaleDateString(this.i18n.locale, { weekday: 'short', month: 'short', day: 'numeric' });
            },
            toggleSlot(slot) {
                if (slot.status !== 'available') return;
                if (this.selectedStarts.includes(slot.start)) {
                    this.selectedStarts = this.selectedStarts.filter(s => s !== slot.start);
                } else if (this.selectedStarts.length < 8) {
                    this.selectedStarts = [...this.selectedStarts, slot.start].sort();
                }
            },
            async fetchSlots() {
                if (!this.activeCourt) return;
                this.loadingSlots = true;
                this.slotError = null;
                this.selectedStarts = [];
                try {
                    const url = this.activeCourt.slots_url + '?date=' + encodeURIComponent(this.selectedDate);
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) throw new Error(this.i18n.load_error);
                    const data = await res.json();
                    this.slots = data.slots || [];
                } catch (e) {
                    this.slotError = e.message || this.i18n.load_error;
                } finally {
                    this.loadingSlots = false;
                }
            },
            selectCourt(courtId) {
                if (Number(this.selectedCourtId) === Number(courtId)) return;
                this.selectedCourtId = courtId;
                this.fetchSlots();
            },
            selectDate(dateStr) {
                if (!dateStr || this.selectedDate === dateStr) return;
                this.selectedDate = dateStr;
                this.fetchSlots();
            }
        }"
        class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 pb-28 lg:pb-12 space-y-8"
    >
        <header>
            <x-ui.back-link :href="route('home')" :label="__('customer.venue_detail.back')" />

            <h1 class="text-heading-1 sm:text-display-m text-ink mt-2">
                {{ $venue->name }}
            </h1>

            <div class="mt-5 border border-border bg-canvas grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-border">
                {{-- Col 1: Location --}}
                <div class="px-5 py-4 min-w-0">
                    <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                        <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                        <span>{{ __('customer.detail.location_label') }}</span>
                    </p>
                    <p class="text-body-s font-medium text-ink mt-1">{{ $addressDisplay }}</p>
                </div>

                {{-- Col 2: Operating Hours --}}
                <div class="px-5 py-4 min-w-0">
                    <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                        <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                        <span>{{ __('customer.venue_detail.operating_hours_label') }}</span>
                    </p>
                    <p class="text-body-s font-medium text-ink mt-1 tabular-nums">
                        {{ __('customer.venue_detail.open_daily', ['open' => $openLabel, 'close' => $closeLabel]) }}
                    </p>
                </div>

                {{-- Col 3: Rating & Reviews --}}
                <div class="px-5 py-4 min-w-0">
                    <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                        <x-icons.star class="w-3.5 h-3.5 text-current shrink-0" />
                        <span>{{ __('customer.venue_detail.rating_label') }}</span>
                    </p>
                    <p class="text-body-s font-medium text-ink mt-1 inline-flex items-center gap-1.5 tabular-nums">
                        @if ($venue->reviews_count > 0)
                            <x-icons.star class="w-3.5 h-3.5 shrink-0" />
                            <span>{{ number_format((float) $venue->reviews_avg_rating, 1) }}</span>
                            <span class="text-muted font-normal">({{ trans_choice('customer.venue_detail.reviews_count', $venue->reviews_count, ['count' => $venue->reviews_count]) }})</span>
                        @else
                            <span class="text-muted font-normal">{{ __('customer.venue_detail.no_reviews_yet') }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_420px] gap-8 lg:gap-10 items-start">
            {{-- Left Column: Cover Image + Overview / Reviews Tabs --}}
            <div class="space-y-6 min-w-0">
                <div class="relative aspect-[3/2] w-full bg-surface overflow-hidden border border-border">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $venue->name }}" class="w-full h-full object-cover" />
                    @else
                        <div class="w-full h-full flex items-center justify-center text-muted">
                            <x-icons.sport :icon="$venue->sportCategory?->icon" class="w-8 h-8 opacity-40" />
                        </div>
                    @endif

                    @if ($venue->sportCategory)
                        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 bg-canvas text-caption text-ink">
                            <x-icons.sport :icon="$venue->sportCategory->icon" class="w-3.5 h-3.5 text-muted" />
                            <span>{{ $venue->sportCategory->name }}</span>
                        </span>
                    @endif
                </div>

                {{-- Tabs --}}
                <div class="border-b border-border flex items-center gap-6">
                    <x-ui.tab
                        href="#overview"
                        @click.prevent="activeTab = 'overview'"
                        x-bind:aria-current="activeTab === 'overview' ? 'page' : null"
                        x-bind:class="activeTab === 'overview' ? 'border-ink text-ink' : 'border-transparent text-muted hover:text-ink'"
                    >
                        {{ __('customer.venue_detail.tab_overview') }}
                    </x-ui.tab>
                    <x-ui.tab
                        href="#reviews"
                        @click.prevent="activeTab = 'reviews'"
                        x-bind:aria-current="activeTab === 'reviews' ? 'page' : null"
                        x-bind:class="activeTab === 'reviews' ? 'border-ink text-ink' : 'border-transparent text-muted hover:text-ink'"
                        class="tabular-nums"
                    >
                        {{ __('customer.venue_detail.tab_reviews') }} ({{ $venue->reviews_count }})
                    </x-ui.tab>
                </div>

                {{-- Tab 1: Overview --}}
                <div x-show="activeTab === 'overview'" class="max-w-2xl">
                    @if ($venue->description)
                        <p class="text-body-m text-muted leading-relaxed whitespace-pre-line">{{ $venue->description }}</p>
                    @else
                        <p class="text-body-m text-muted">{{ __('customer.venue_detail.about_empty') }}</p>
                    @endif
                </div>

                {{-- Tab 2: Reviews --}}
                <div x-show="activeTab === 'reviews'" x-cloak class="space-y-4">
                    @if ($venue->reviews->isEmpty())
                        <div class="border border-border bg-canvas py-12">
                            <x-ui.empty-state
                                :title="__('customer.venue_detail.reviews_empty_title')"
                                :body="__('customer.venue_detail.reviews_empty_body')"
                                icon="star"
                            />
                        </div>
                    @else
                        @foreach ($venue->reviews as $review)
                            <x-cards.review-card :review="$review" />
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Right Column: Sticky Booking Panel --}}
            <aside class="lg:sticky lg:top-24 border border-border bg-canvas flex flex-col divide-y divide-border">
                @if ($selectedCourt)
                    {{-- Row 1: Active Court, Hourly Rate & Court Selector --}}
                    <div class="px-6 py-5 space-y-4">
                        <div class="flex items-baseline justify-between gap-3 tabular-nums">
                            <p class="text-heading-3 text-ink truncate" x-text="activeCourt?.name"></p>
                            <p class="shrink-0 flex items-baseline gap-1">
                                <span class="text-heading-3 text-ink" x-text="formatRupiah(hourlyPrice)"></span>
                                <span class="text-body-s text-muted">{{ __('nav.common.per_hour_slash') }}</span>
                            </p>
                        </div>

                        @if ($errors->any())
                            <x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert>
                        @endif

                        {{-- 1. Court --}}
                        <div class="space-y-3">
                            <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                                <x-icons.court-sport class="w-3.5 h-3.5 shrink-0" />
                                <span>{{ __('customer.venue_detail.step_court') }}</span>
                            </p>

                            <div class="space-y-2">
                                @foreach ($venue->courts as $court)
                                    <button
                                        type="button"
                                        @click="selectCourt({{ $court->id }})"
                                        :aria-pressed="(Number(selectedCourtId) === {{ $court->id }}).toString()"
                                        :class="Number(selectedCourtId) === {{ $court->id }} ? 'border-accent bg-surface' : 'border-border-strong bg-canvas hover:border-ink hover:bg-surface'"
                                        class="w-full text-left px-4 py-3 border transition-colors duration-150 flex items-center justify-between gap-3 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                    >
                                        <div class="min-w-0">
                                            <p class="text-label text-ink truncate">{{ $court->name }}</p>
                                            @if ($court->surface_type)
                                                <p class="text-caption text-muted truncate">{{ $court->surface_type }}</p>
                                            @endif
                                        </div>
                                        <span class="text-body-s font-medium text-ink tabular-nums shrink-0">
                                            Rp{{ number_format((int) $court->price_per_hour, 0, ',', '.') }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Row 2: Date & Time Selectors --}}
                    <div class="px-6 py-5 space-y-5">
                        {{-- 2. Date --}}
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                                    <x-icons.calendar class="w-3.5 h-3.5 shrink-0" />
                                    <span>{{ __('customer.venue_detail.step_date') }}</span>
                                </p>
                                <button
                                    type="button"
                                    @click="showDatePicker = !showDatePicker"
                                    class="text-label text-accent hover:text-accent-hover hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                >
                                    {{ __('customer.venue_detail.other_date') }}
                                </button>
                            </div>

                            <div class="grid grid-cols-5 border border-border divide-x divide-border bg-canvas">
                                @foreach ($quickDates as $qd)
                                    <x-ui.day-chip
                                        :day="$qd['day']"
                                        :date="$qd['date']"
                                        :today="$qd['is_today']"
                                        @click="selectDate('{{ $qd['value'] }}')"
                                        x-bind:aria-pressed="(selectedDate === '{{ $qd['value'] }}').toString()"
                                        x-bind:class="selectedDate === '{{ $qd['value'] }}' ? '!bg-accent !text-canvas' : '!bg-canvas !text-ink hover:!bg-surface'"
                                    />
                                @endforeach
                            </div>

                            <div x-show="showDatePicker" x-cloak>
                                <input
                                    type="date"
                                    min="{{ now()->toDateString() }}"
                                    :value="selectedDate"
                                    @change="selectDate($event.target.value)"
                                    class="h-11 w-full border border-border-strong bg-canvas px-4 text-body-m text-ink tabular-nums hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                                />
                            </div>
                        </div>

                        {{-- 3. Time --}}
                        <div class="space-y-3">
                            <p class="flex items-center gap-1.5 text-caption uppercase tracking-[0.06em] text-muted">
                                <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                                <span>{{ __('customer.venue_detail.step_hours') }}</span>
                            </p>

                            <template x-if="slotError">
                                <x-ui.alert tone="danger">
                                    <span x-text="slotError"></span>
                                </x-ui.alert>
                            </template>

                            <div class="relative">
                                <div
                                    x-show="loadingSlots"
                                    x-cloak
                                    class="absolute inset-0 z-10 bg-canvas/80 flex items-center justify-center"
                                >
                                    <x-icons.circle-notch class="w-5 h-5 text-accent animate-spin" />
                                </div>

                                <div class="grid grid-cols-4 gap-2">
                                    <template x-for="slot in slots" :key="slot.start">
                                        <button
                                            type="button"
                                            @click="toggleSlot(slot)"
                                            :disabled="slot.status !== 'available'"
                                            :aria-pressed="selectedStarts.includes(slot.start) ? 'true' : 'false'"
                                            :class="{
                                                'bg-surface border-border text-subtle line-through cursor-not-allowed': slot.status !== 'available',
                                                'bg-accent border-accent text-canvas': slot.status === 'available' && selectedStarts.includes(slot.start),
                                                'bg-canvas border-border-strong text-ink hover:border-ink hover:bg-surface': slot.status === 'available' && !selectedStarts.includes(slot.start),
                                            }"
                                            class="h-11 border text-label tabular-nums transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                            x-text="slot.start"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-4 text-caption text-muted pt-1">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="size-3 border border-border-strong bg-canvas inline-block"></span>
                                    {{ __('customer.venue_detail.legend_open') }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="size-3 bg-accent inline-block"></span>
                                    {{ __('customer.venue_detail.legend_selected') }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="size-3 border border-border bg-surface inline-block"></span>
                                    {{ __('customer.venue_detail.legend_taken') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Row 3: Summary & Action CTA --}}
                    <div class="px-6 py-5 flex flex-col gap-5">
                        <div class="space-y-3 tabular-nums">
                            <div class="flex items-center justify-between gap-4 text-body-s">
                                <span class="inline-flex items-center gap-1.5 text-muted">
                                    <x-icons.calendar class="w-3.5 h-3.5 shrink-0" />
                                    <span x-text="formatDateLabel(selectedDate)"></span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 font-medium text-ink text-right">
                                    <x-icons.clock class="w-3.5 h-3.5 text-muted shrink-0" />
                                    <span x-text="selectedTimeSummary"></span>
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-4 text-body-s" x-show="selectedStarts.length > 0" x-cloak>
                                <span class="text-muted" x-text="formatRupiah(hourlyPrice) + ' × ' + selectedStarts.length + ' ' + (selectedStarts.length === 1 ? i18n.hour_one : i18n.hour_many)"></span>
                                <span class="font-medium text-ink" x-text="formatRupiah(totalPrice)"></span>
                            </div>

                            <div class="flex items-center justify-between gap-4 pt-4 border-t border-border">
                                <span class="font-semibold text-body-m text-ink">{{ __('customer.venue_detail.total') }}</span>
                                <span class="text-heading-3 text-ink" x-text="formatRupiah(totalPrice)"></span>
                            </div>
                        </div>

                        @auth
                            @if (auth()->user()->isCustomer())
                                <form x-ref="bookingForm" method="POST" action="{{ route('customer.bookings.store') }}">
                                    @csrf
                                    <input type="hidden" name="court_id" :value="selectedCourtId" />
                                    <input type="hidden" name="booking_date" :value="selectedDate" />
                                    <template x-for="slotStart in selectedStarts" :key="'hidden-' + slotStart">
                                        <input type="hidden" name="slots[]" :value="slotStart" />
                                    </template>

                                    <x-ui.button
                                        type="submit"
                                        size="lg"
                                        class="w-full"
                                        x-bind:disabled="selectedStarts.length === 0"
                                    >
                                        {{ __('customer.venue_detail.book_cta') }}
                                    </x-ui.button>
                                </form>
                            @else
                                <x-ui.alert tone="info">
                                    {{ __('customer.venue_detail.switch_customer_notice') }}
                                </x-ui.alert>
                            @endif
                        @else
                            <x-ui.button :href="route('login')" size="lg" class="w-full">
                                {{ __('customer.venue_detail.login_to_book') }}
                            </x-ui.button>
                        @endauth
                    </div>
                @else
                    <div class="p-6">
                        <x-ui.empty-state
                            :title="__('customer.venue_detail.no_courts_title')"
                            :body="__('customer.venue_detail.no_courts_body')"
                        />
                    </div>
                @endif
            </aside>
        </div>

        {{-- Mobile Sticky Book Bar --}}
        @if ($selectedCourt)
            <div
                x-show="selectedStarts.length > 0"
                x-cloak
                class="lg:hidden fixed inset-x-0 bottom-0 z-30 bg-canvas border-t border-border px-4 py-3 flex items-center justify-between gap-4 tabular-nums"
            >
                <div class="min-w-0">
                    <p class="text-heading-3 text-ink leading-tight" x-text="formatRupiah(totalPrice)"></p>
                    <p class="text-caption text-muted truncate" x-text="formatDateLabel(selectedDate) + ' · ' + selectedTimeSummary"></p>
                </div>

                @auth
                    @if (auth()->user()->isCustomer())
                        <x-ui.button type="button" class="shrink-0" @click="$refs.bookingForm.requestSubmit()">
                            {{ __('customer.venue_detail.book_cta') }}
                        </x-ui.button>
                    @endif
                @else
                    <x-ui.button :href="route('login')" class="shrink-0">
                        {{ __('customer.venue_detail.login_to_book') }}
                    </x-ui.button>
                @endauth
            </div>
        @endif
    </div>
</x-app-layout>
