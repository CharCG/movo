<x-app-layout :title="__('vendor.reviews.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('vendor.reviews.heading') }}</h1>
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
                    :title="__('vendor.reviews.no_venue_title')"
                    :body="__('vendor.reviews.no_venue_body')"
                    icon="store"
                >
                    <x-slot:actions>
                        <x-ui.button :href="route('vendor.venues.create')">
                            <x-icons.plus class="w-3.5 h-3.5" />
                            <span>{{ __('vendor.dashboard.add_venue') }}</span>
                        </x-ui.button>
                    </x-slot:actions>
                </x-ui.empty-state>
            </div>
        @else
            {{-- 3-Column KPI Grid --}}
            <section class="border border-border bg-canvas grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-border tabular-nums">
                <div class="p-6 min-w-0">
                    <p class="text-caption uppercase tracking-[0.06em] text-muted">
                        {{ __('vendor.reviews.kpi_rating') }}
                    </p>
                    <p class="text-heading-1 text-ink mt-2 inline-flex items-center gap-2">
                        @if ($reviewsCount > 0 && ! is_null($avgRating))
                            <span>{{ number_format((float) $avgRating, 1) }}</span>
                            <x-icons.star class="w-5 h-5 text-star" />
                        @else
                            <span>{{ __('nav.common.new') }}</span>
                        @endif
                    </p>
                </div>

                <div class="p-6 min-w-0">
                    <p class="text-caption uppercase tracking-[0.06em] text-muted">
                        {{ __('vendor.reviews.kpi_reviews') }}
                    </p>
                    <p class="text-heading-1 text-ink mt-2">
                        {{ $reviewsCount }}
                    </p>
                </div>

                <div class="p-6 min-w-0">
                    <p class="text-caption uppercase tracking-[0.06em] text-muted">
                        {{ __('vendor.reviews.kpi_needs_reply') }}
                    </p>
                    <p class="text-heading-1 text-ink mt-2">
                        {{ $needsReplyCount }}
                    </p>
                </div>
            </section>

            {{-- Reviews List --}}
            @if ($reviews->isEmpty())
                <div class="border border-border bg-canvas py-12">
                    <x-ui.empty-state
                        :title="__('vendor.reviews.empty_title')"
                        :body="__('vendor.reviews.empty_body')"
                        icon="star"
                    />
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($reviews as $review)
                        <div x-data="{ replying: {{ (int) old('review_id') === $review->id && $errors->has('vendor_reply') ? 'true' : 'false' }} }" class="space-y-3">
                            <x-cards.review-card :review="$review">
                                <x-slot:actions>
                                    <x-ui.button
                                        type="button"
                                        variant="secondary"
                                        size="sm"
                                        class="md:w-full"
                                        @click="replying = !replying"
                                    >
                                        <x-icons.pen class="w-3.5 h-3.5" />
                                        <span>{{ $review->vendor_reply ? __('vendor.reviews.edit_reply_cta') : __('vendor.reviews.reply_cta') }}</span>
                                    </x-ui.button>
                                </x-slot:actions>
                            </x-cards.review-card>

                            <form
                                x-show="replying"
                                x-cloak
                                method="POST"
                                action="{{ route('vendor.reviews.reply', $review) }}"
                                class="border border-border bg-canvas p-6 space-y-4"
                            >
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="review_id" value="{{ $review->id }}" />

                                <div class="space-y-2">
                                    <label for="vendor_reply_{{ $review->id }}" class="block text-label text-ink">
                                        {{ __('vendor.reviews.reply_label') }}
                                    </label>
                                    <textarea
                                        id="vendor_reply_{{ $review->id }}"
                                        name="vendor_reply"
                                        rows="3"
                                        required
                                        placeholder="{{ __('vendor.reviews.reply_placeholder') }}"
                                        class="w-full border border-border-strong bg-canvas px-4 py-3 text-body-m text-ink placeholder:text-subtle hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                                    >{{ (int) old('review_id') === $review->id ? old('vendor_reply', $review->vendor_reply) : $review->vendor_reply }}</textarea>

                                    @if ((int) old('review_id') === $review->id)
                                        @error('vendor_reply')
                                            <p class="flex items-center gap-1.5 text-body-s text-danger">
                                                <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
                                                <span>{{ $message }}</span>
                                            </p>
                                        @enderror
                                    @endif
                                </div>

                                <div class="flex items-center justify-end gap-3">
                                    <x-ui.button type="button" variant="secondary" size="sm" @click="replying = false">
                                        {{ __('nav.common.cancel') }}
                                    </x-ui.button>
                                    <x-ui.button type="submit" size="sm">
                                        {{ __('vendor.reviews.save_reply_cta') }}
                                    </x-ui.button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-center pt-4">
                    <x-ui.pagination :paginator="$reviews" />
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
