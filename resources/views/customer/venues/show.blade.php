@php
    use Illuminate\Support\Facades\Storage;

    $coverUrl = $venue->cover_image
        ? (str_starts_with($venue->cover_image, 'http')
            ? $venue->cover_image
            : Storage::disk(config('filesystems.media_disk', 'public'))->url($venue->cover_image))
        : null;

    $openLabel = substr($venue->open_time, 0, 5);
    $closeLabel = substr($venue->close_time, 0, 5);

    $courtsPayload = $venue->courts->map(fn ($court) => [
        'id' => $court->id,
        'name' => $court->name,
        'surface_type' => $court->surface_type,
        'price_per_hour' => (int) $court->price_per_hour,
        'slots_url' => route('venues.courts.slots', ['venue' => $venue, 'court' => $court]),
    ])->values()->all();

    $mapsQuery = urlencode("{$venue->name}, {$venue->address}, {$venue->city}");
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
                if (!picked.length) return 'No hours selected';
                if (picked.length === 1) return picked[0].start + '–' + picked[0].end;
                return picked.map(s => s.start).join(', ');
            },
            formatRupiah(amount) {
                return 'Rp' + Number(amount || 0).toLocaleString('id-ID');
            },
            formatDateLabel(isoDate) {
                if (!isoDate) return '';
                const dt = new Date(isoDate + 'T00:00:00');
                return dt.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
            },
            toggleSlot(slot) {
                if (slot.status !== 'available') return;
                if (this.selectedStarts.includes(slot.start)) {
                    this.selectedStarts = this.selectedStarts.filter(s => s !== slot.start);
                } else {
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
                    if (!res.ok) throw new Error('Unable to load slot availability.');
                    const data = await res.json();
                    this.slots = data.slots || [];
                } catch (e) {
                    this.slotError = e.message || 'Unable to load slot availability.';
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
        class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-8 space-y-5"
    >
        <div>
            <x-ui.back-link :href="route('venues.index')" label="Back" />

            <h1 class="font-display text-heading-1 sm:text-display-m text-primary mt-1.5">
                {{ $venue->name }}
            </h1>

            <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-body-s text-secondary">
                <span class="inline-flex items-center gap-1.5">
                    <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ $venue->address }}, {{ $venue->city }}</span>
                </span>

                @if ($venue->sportCategory)
                    <span class="inline-flex items-center gap-1.5">
                        <x-icons.sport :icon="$venue->sportCategory->icon ?? $venue->sportCategory->name" class="text-xs text-brand" />
                        <span>{{ $venue->sportCategory->name }}</span>
                    </span>
                @endif

                <span class="inline-flex items-center gap-1.5">
                    <x-icons.clock class="w-3.5 h-3.5 shrink-0" />
                    <span>Open {{ $openLabel }}–{{ $closeLabel }} every day</span>
                </span>

                <span class="inline-flex items-center gap-1 text-primary font-medium">
                    <x-icons.star class="w-3.5 h-3.5 text-warning" />
                    @if ($venue->reviews_count > 0)
                        <span>{{ number_format((float) $venue->reviews_avg_rating, 1) }}</span>
                        <span class="text-secondary font-normal">({{ $venue->reviews_count }} {{ Str::plural('review', $venue->reviews_count) }})</span>
                    @else
                        <span class="text-secondary font-normal">No reviews yet</span>
                    @endif
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-8 items-start">
            {{-- Left Column: Cover Image + Tabs + Details / Courts / Reviews --}}
            <div class="space-y-6 min-w-0">
                <div class="aspect-[3/2] w-full rounded-xl bg-muted overflow-hidden border border-subtle">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $venue->name }}" class="w-full h-full object-cover" />
                    @else
                        <div class="w-full h-full flex items-center justify-center text-secondary">
                            <x-icons.sport :icon="$venue->sportCategory?->icon ?? $venue->sportCategory?->name" class="text-3xl opacity-40" />
                        </div>
                    @endif
                </div>

                {{-- Tabs --}}
                <div class="border-b border-subtle flex items-center gap-6">
                    <x-ui.tab
                        href="#overview"
                        @click.prevent="activeTab = 'overview'"
                        x-bind:aria-current="activeTab === 'overview' ? 'page' : null"
                        x-bind:class="activeTab === 'overview' ? 'border-selected text-primary' : 'border-transparent text-secondary hover:text-primary'"
                    >
                        Overview &amp; Courts
                    </x-ui.tab>
                    <x-ui.tab
                        href="#reviews"
                        @click.prevent="activeTab = 'reviews'"
                        x-bind:aria-current="activeTab === 'reviews' ? 'page' : null"
                        x-bind:class="activeTab === 'reviews' ? 'border-selected text-primary' : 'border-transparent text-secondary hover:text-primary'"
                    >
                        Reviews ({{ $venue->reviews_count }})
                    </x-ui.tab>
                </div>

                {{-- Tab 1: Overview & Courts --}}
                <div x-show="activeTab === 'overview'" class="space-y-8">
                    @if ($venue->description)
                        <section class="space-y-2">
                            <h2 class="font-display text-heading-2 text-primary">About this venue</h2>
                            <p class="text-body-m text-secondary leading-relaxed whitespace-pre-line">{{ $venue->description }}</p>
                        </section>
                    @endif

                    <section class="space-y-3">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="font-display text-heading-2 text-primary">Select a court</h2>
                            <span class="text-body-s text-secondary">{{ $venue->courts->count() }} active {{ Str::plural('court', $venue->courts->count()) }}</span>
                        </div>

                        <div class="space-y-3">
                            @foreach ($venue->courts as $court)
                                <button
                                    type="button"
                                    @click="selectCourt({{ $court->id }})"
                                    :class="Number(selectedCourtId) === {{ $court->id }} ? 'border-selected bg-brand-subtle/40' : 'border-subtle bg-canvas hover:border-hover'"
                                    class="w-full text-left p-5 rounded-lg border transition-colors flex items-center justify-between gap-4 focus-visible:outline-none focus-visible:shadow-focus-ring"
                                >
                                    <div class="min-w-0">
                                        <p class="font-display text-heading-3 text-primary truncate">{{ $court->name }}</p>
                                        @if ($court->surface_type)
                                            <p class="text-body-s text-secondary mt-0.5">{{ $court->surface_type }}</p>
                                        @endif
                                    </div>

                                    <div class="text-right shrink-0">
                                        <p class="font-display text-heading-3 text-primary">
                                            Rp{{ number_format((int) $court->price_per_hour, 0, ',', '.') }}
                                        </p>
                                        <p class="text-caption text-secondary">per hour</p>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </section>

                    <section class="space-y-3">
                        <h2 class="font-display text-heading-2 text-primary">Details</h2>
                        <div class="rounded-lg border border-subtle bg-canvas p-5 space-y-3">
                            <x-ui.summary-row label="Sport" :value="$venue->sportCategory?->name ?? '-'" />
                            <x-ui.summary-row label="Opening hours" value="{{ $openLabel }}–{{ $closeLabel }}, every day" />
                            <x-ui.summary-row label="City" :value="$venue->city" />
                            <x-ui.summary-row label="Address" :value="$venue->address" />
                        </div>

                        <x-ui.text-link href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}" target="_blank" rel="noopener noreferrer">
                            Open in Google Maps
                        </x-ui.text-link>
                    </section>
                </div>

                {{-- Tab 2: Venue Reviews --}}
                <div x-show="activeTab === 'reviews'" x-cloak class="space-y-4">
                    @if ($venue->reviews->isEmpty())
                        <div class="rounded-xl border border-subtle bg-canvas py-10">
                            <x-ui.empty-state
                                title="No reviews yet"
                                body="Reviews appear automatically after customers complete their booked sessions."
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

            {{-- Right Column: Sticky Booking Widget --}}
            <aside class="lg:sticky lg:top-24 rounded-xl border border-subtle bg-canvas shadow-overlay p-6 space-y-6">
                @if ($selectedCourt)
                    <div class="flex items-baseline justify-between gap-2 pb-4 border-b border-subtle">
                        <div class="min-w-0">
                            <p class="text-caption text-secondary truncate" x-text="activeCourt?.name"></p>
                            <p class="mt-0.5 flex items-baseline gap-1">
                                <span class="font-display text-heading-2 text-primary" x-text="formatRupiah(hourlyPrice)"></span>
                                <span class="text-body-s text-secondary">/ hour</span>
                            </p>
                        </div>
                    </div>

                    {{-- 1. Pick a date --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-label-m text-primary">1. Pick a date</p>
                            <button
                                type="button"
                                @click="showDatePicker = !showDatePicker"
                                class="text-body-s-medium text-brand hover:underline focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm"
                            >
                                Other date
                            </button>
                        </div>

                        <div class="flex items-center gap-2 overflow-x-auto pb-1">
                            @foreach ($quickDates as $qd)
                                <x-ui.day-chip
                                    :day="$qd['day']"
                                    :date="$qd['date']"
                                    @click="selectDate('{{ $qd['value'] }}')"
                                    x-bind:aria-pressed="(selectedDate === '{{ $qd['value'] }}').toString()"
                                    x-bind:class="selectedDate === '{{ $qd['value'] }}' ? '!bg-brand !border-selected !text-on-brand' : '!bg-canvas !border-input !text-primary hover:!border-selected hover:!bg-brand-subtle'"
                                />
                            @endforeach
                        </div>

                        <div x-show="showDatePicker" x-cloak>
                            <input
                                type="date"
                                min="{{ now()->toDateString() }}"
                                :value="selectedDate"
                                @change="selectDate($event.target.value)"
                                class="h-12 w-full rounded-md border border-input px-4 text-body-m text-primary focus:border-focus focus:ring-0 focus:shadow-focus-ring"
                            />
                        </div>
                    </div>

                    {{-- 2. Pick hours --}}
                    <div class="space-y-3">
                        <div>
                            <p class="text-label-m text-primary">2. Pick hours</p>
                            <p class="text-caption text-secondary mt-0.5">Select one or more available hourly slots.</p>
                        </div>

                        <template x-if="slotError">
                            <x-ui.alert tone="danger">
                                <span x-text="slotError"></span>
                            </x-ui.alert>
                        </template>

                        <div class="relative">
                            <div
                                x-show="loadingSlots"
                                x-cloak
                                class="absolute inset-0 z-10 bg-canvas/75 flex items-center justify-center rounded-md"
                            >
                                <x-icons.circle-notch class="w-5 h-5 text-brand animate-spin" />
                            </div>

                            <div class="grid grid-cols-4 gap-2">
                                <template x-for="slot in slots" :key="slot.start">
                                    <button
                                        type="button"
                                        @click="toggleSlot(slot)"
                                        :disabled="slot.status !== 'available'"
                                        :aria-pressed="selectedStarts.includes(slot.start) ? 'true' : 'false'"
                                        :class="{
                                            'bg-muted border-subtle text-disabled line-through cursor-not-allowed': slot.status !== 'available',
                                            'bg-brand border-selected text-on-brand': slot.status === 'available' && selectedStarts.includes(slot.start),
                                            'bg-canvas border-input text-primary hover:border-selected hover:bg-brand-subtle': slot.status === 'available' && !selectedStarts.includes(slot.start),
                                        }"
                                        class="h-11 rounded-sm border text-label-m transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring"
                                        x-text="slot.start"
                                    ></button>
                                </template>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 text-caption text-secondary pt-1">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="size-3 rounded-[3px] border border-input bg-canvas inline-block"></span>
                                Open
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="size-3 rounded-[3px] bg-brand inline-block"></span>
                                Selected
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="size-3 rounded-[3px] bg-muted inline-block"></span>
                                Taken or past
                            </span>
                        </div>
                    </div>

                    {{-- Summary --}}
                    <div class="space-y-2.5 pt-4 border-t border-subtle">
                        <div class="flex items-center justify-between gap-4 text-body-s">
                            <span class="text-secondary" x-text="formatDateLabel(selectedDate)"></span>
                            <span class="font-medium text-primary text-right" x-text="selectedTimeSummary"></span>
                        </div>

                        <div class="flex items-center justify-between gap-4 text-body-s" x-show="selectedStarts.length > 0" x-cloak>
                            <span class="text-secondary" x-text="formatRupiah(hourlyPrice) + ' × ' + selectedStarts.length + ' ' + (selectedStarts.length === 1 ? 'hour' : 'hours')"></span>
                            <span class="font-medium text-primary" x-text="formatRupiah(totalPrice)"></span>
                        </div>

                        <div class="flex items-center justify-between gap-4 pt-3 border-t border-subtle">
                            <span class="font-semibold text-body-m text-primary">Total</span>
                            <span class="font-display text-heading-3 text-primary" x-text="formatRupiah(totalPrice)"></span>
                        </div>
                    </div>

                    {{-- Action CTA --}}
                    @auth
                        @if (auth()->user()->isCustomer())
                            <form method="POST" action="{{ route('customer.bookings.store') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="court_id" :value="selectedCourtId" />
                                <input type="hidden" name="booking_date" :value="selectedDate" />
                                <template x-for="slotStart in selectedStarts" :key="'hidden-' + slotStart">
                                    <input type="hidden" name="slots[]" :value="slotStart" />
                                </template>

                                <x-ui.button
                                    type="submit"
                                    class="w-full"
                                    x-bind:disabled="selectedStarts.length === 0"
                                >
                                    <span x-text="selectedStarts.length > 0 ? 'Book ' + selectedStarts.length + ' ' + (selectedStarts.length === 1 ? 'hour' : 'hours') : 'Select hours to book'">
                                        Select hours to book
                                    </span>
                                </x-ui.button>
                            </form>
                        @else
                            <x-ui.alert tone="info">
                                Switch to a Customer account to create a booking.
                            </x-ui.alert>
                        @endif
                    @else
                        <x-ui.button :href="route('login')" class="w-full">
                            Log in to book
                        </x-ui.button>
                    @endauth
                @else
                    <x-ui.empty-state
                        title="No active courts"
                        body="This venue currently has no courts open for booking."
                    />
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
