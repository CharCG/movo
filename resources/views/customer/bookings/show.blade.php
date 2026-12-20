@php
    $isReviewable = $booking->isReviewable();
@endphp

<x-app-layout :title="__('customer.detail.page_title', ['code' => $booking->booking_code])">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <x-ui.back-link :href="route('customer.bookings.index')" :label="__('customer.detail.back')" />

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        @if (session('warning'))
            <x-ui.alert tone="warning" dismissible>{{ session('warning') }}</x-ui.alert>
        @endif

        <x-bookings.progress :booking="$booking" />

        {{-- E-Ticket Card --}}
        <x-cards.ticket-card :booking="$booking" />

        {{-- Review Section --}}
        @if ($booking->review)
            <section class="flex flex-col gap-4 pt-6 border-t border-border" x-data="{ editing: {{ $errors->has('rating') || $errors->has('comment') ? 'true' : 'false' }}, rating: {{ (int) old('rating', $booking->review->rating) }} }">
                <h2 class="text-heading-3 text-ink">{{ __('customer.review.your_review') }}</h2>

                <div x-show="!editing">
                    <x-cards.review-card :review="$booking->review">
                        <x-slot:actions>
                            <x-ui.button type="button" variant="secondary" size="sm" class="md:w-full" @click="editing = true">
                                <x-icons.pen class="w-3.5 h-3.5" />
                                <span>{{ __('nav.common.edit') }}</span>
                            </x-ui.button>

                            <form
                                method="POST"
                                action="{{ route('customer.reviews.destroy', $booking->review) }}"
                                onsubmit="return confirm(@js(__('customer.review.delete_confirm')))"
                                class="md:w-full"
                            >
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="danger" size="sm" class="md:w-full">
                                    <x-icons.trash class="w-3.5 h-3.5" />
                                    <span>{{ __('nav.common.delete') }}</span>
                                </x-ui.button>
                            </form>
                        </x-slot:actions>
                    </x-cards.review-card>
                </div>

                <form
                    x-show="editing"
                    x-cloak
                    method="POST"
                    action="{{ route('customer.reviews.update', $booking->review) }}"
                    class="border border-border bg-canvas p-6 flex flex-col gap-5"
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="rating" :value="rating" />

                    <div class="space-y-2">
                        <p class="text-label text-ink">{{ __('customer.review.rating_label') }}</p>
                        <div class="flex items-center gap-2">
                            @for ($star = 1; $star <= 5; $star++)
                                <button
                                    type="button"
                                    @click="rating = {{ $star }}"
                                    :aria-pressed="(rating >= {{ $star }}).toString()"
                                    aria-label="{{ __('customer.review.star_label', ['count' => $star]) }}"
                                    class="size-11 border flex items-center justify-center transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                    :class="rating >= {{ $star }} ? 'bg-star/10 border-star text-star' : 'bg-canvas border-border text-subtle hover:text-star'"
                                >
                                    <x-icons.star class="w-5 h-5 text-current" />
                                </button>
                            @endfor
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="edit_review_comment" class="block text-label text-ink">
                            {{ __('customer.review.comment_label') }}
                            <span class="font-normal text-muted">({{ __('nav.common.optional') }})</span>
                        </label>
                        <textarea
                            id="edit_review_comment"
                            name="comment"
                            rows="3"
                            placeholder="{{ __('customer.review.comment_placeholder') }}"
                            class="w-full border border-border-strong bg-canvas px-4 py-3 text-body-m text-ink placeholder:text-subtle hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                        >{{ old('comment', $booking->review->comment) }}</textarea>
                        @error('comment')
                            <p class="flex items-center gap-1.5 text-body-s text-danger">
                                <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <x-ui.button type="button" variant="secondary" size="sm" @click="editing = false">
                            {{ __('nav.common.cancel') }}
                        </x-ui.button>
                        <x-ui.button type="submit" size="sm">
                            {{ __('customer.review.update_cta') }}
                        </x-ui.button>
                    </div>
                </form>
            </section>
        @elseif ($isReviewable)
            <section
                x-data="{ rating: {{ (int) old('rating', 5) }} }"
                class="border border-border bg-canvas p-6 flex flex-col gap-5"
            >
                <div>
                    <h2 class="text-heading-3 text-ink">{{ __('customer.review.section_title') }}</h2>
                    <p class="text-body-s text-muted mt-1">{{ __('customer.review.section_subtitle') }}</p>
                </div>

                @if ($errors->has('rating') || $errors->has('comment'))
                    <x-ui.alert tone="danger">{{ $errors->first('rating') ?: $errors->first('comment') }}</x-ui.alert>
                @endif

                <form method="POST" action="{{ route('customer.reviews.store', $booking) }}" class="flex flex-col gap-5">
                    @csrf
                    <input type="hidden" name="rating" :value="rating" />

                    <div class="space-y-2">
                        <p class="text-label text-ink">{{ __('customer.review.rating_label') }}</p>
                        <div class="flex items-center gap-2">
                            @for ($star = 1; $star <= 5; $star++)
                                <button
                                    type="button"
                                    @click="rating = {{ $star }}"
                                    :aria-pressed="(rating >= {{ $star }}).toString()"
                                    aria-label="{{ __('customer.review.star_label', ['count' => $star]) }}"
                                    class="size-11 border flex items-center justify-center transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                    :class="rating >= {{ $star }} ? 'bg-star/10 border-star text-star' : 'bg-canvas border-border text-subtle hover:text-star'"
                                >
                                    <x-icons.star class="w-5 h-5 text-current" />
                                </button>
                            @endfor
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="review_comment" class="block text-label text-ink">
                            {{ __('customer.review.comment_label') }}
                            <span class="font-normal text-muted">({{ __('nav.common.optional') }})</span>
                        </label>
                        <textarea
                            id="review_comment"
                            name="comment"
                            rows="3"
                            placeholder="{{ __('customer.review.comment_placeholder') }}"
                            class="w-full border border-border-strong bg-canvas px-4 py-3 text-body-m text-ink placeholder:text-subtle hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                        >{{ old('comment') }}</textarea>
                    </div>

                    <x-ui.button type="submit">
                        {{ __('customer.review.submit_cta') }}
                    </x-ui.button>
                </form>
            </section>
        @endif
    </div>
</x-app-layout>
