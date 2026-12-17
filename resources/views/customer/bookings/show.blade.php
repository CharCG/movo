@php
    use App\Enums\BookingStatus;

    $locale = app()->getLocale();

    $statusConfig = match ($booking->status) {
        BookingStatus::Paid => [
            'wrap' => 'border border-success/25 border-l-2 border-l-success bg-success-surface text-success',
            'icon' => 'circle-check',
            'title' => __('customer.detail.paid_title'),
            'subtitle' => __('customer.detail.paid_subtitle'),
        ],
        BookingStatus::Pending => [
            'wrap' => 'border border-warning/25 border-l-2 border-l-warning bg-warning-surface text-warning',
            'icon' => 'hourglass-half',
            'title' => __('customer.detail.pending_title'),
            'subtitle' => __('customer.detail.pending_subtitle', [
                'code' => $booking->booking_code,
                'time' => $booking->expires_at?->format('H:i') ?? '--:--',
            ]),
        ],
        BookingStatus::Expired => [
            'wrap' => 'border border-border border-l-2 border-l-border-strong bg-surface text-muted',
            'icon' => 'circle-exclamation',
            'title' => __('customer.detail.expired_title'),
            'subtitle' => __('customer.detail.expired_subtitle', ['code' => $booking->booking_code]),
        ],
        BookingStatus::Cancelled => [
            'wrap' => 'border border-danger/25 border-l-2 border-l-danger bg-danger-surface text-danger',
            'icon' => 'circle-x',
            'title' => __('customer.detail.cancelled_title'),
            'subtitle' => null,
        ],
    };

    $payment = $booking->latestPayment;
    $paidDateLabel = $payment?->paid_at
        ? $payment->paid_at->copy()->locale($locale)->isoFormat('D MMM, HH:mm')
        : null;

    $isPaid = $booking->status === BookingStatus::Paid;
    $isPending = $booking->status === BookingStatus::Pending;
    $isCancelled = $booking->status === BookingStatus::Cancelled;
    $isExpired = $booking->status === BookingStatus::Expired;

    $steps = [
        [
            'label' => __('customer.detail.step_booked'),
            'time' => $booking->created_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
            'state' => 'done',
            'icon' => 'check',
        ],
        [
            'label' => __('customer.detail.step_payment'),
            'time' => $isPaid
                ? ($paidDateLabel ?? $payment?->created_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'))
                : ($isPending ? __('customer.detail.step_awaiting') : $payment?->created_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm')),
            'state' => match (true) {
                $isPaid => 'done',
                $isPending => 'active',
                $isCancelled => 'danger',
                default => 'muted',
            },
            'icon' => match (true) {
                $isPaid => 'check',
                $isPending => 'wallet',
                $isCancelled => 'x',
                default => 'hourglass-half',
            },
        ],
        [
            'label' => match (true) {
                $isPaid => __('customer.detail.step_confirmed'),
                $isCancelled => __('customer.detail.step_cancelled'),
                $isExpired => __('customer.detail.step_expired'),
                default => __('customer.detail.step_confirmed'),
            },
            'time' => match (true) {
                $isPaid => $paidDateLabel ?? $booking->updated_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
                $isCancelled => $booking->updated_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
                $isExpired => ($booking->expires_at ?? $booking->updated_at)?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
                default => null,
            },
            'state' => match (true) {
                $isPaid => 'success',
                $isCancelled => 'danger',
                $isExpired => 'muted',
                default => 'upcoming',
            },
            'icon' => match (true) {
                $isPaid => 'check',
                $isCancelled => 'x',
                $isExpired => 'circle-exclamation',
                default => 'circle-check',
            },
        ],
    ];

    $connector1Class = ($isPaid || $payment !== null) ? 'bg-accent' : 'bg-border';
    $connector2Class = match (true) {
        $isPaid => 'bg-accent',
        $isCancelled => 'bg-danger/40',
        default => 'bg-border',
    };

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

        {{-- Status Banner --}}
        <section class="p-6 sm:p-8 space-y-2 {{ $statusConfig['wrap'] }}">
            <div class="flex items-center gap-3">
                <x-dynamic-component :component="'icons.'.$statusConfig['icon']" class="w-5 h-5 shrink-0" />
                <h1 class="text-heading-2 sm:text-heading-1 text-ink">
                    {{ $statusConfig['title'] }}
                </h1>
            </div>
            @if (! empty($statusConfig['subtitle']))
                <p class="text-body-m text-muted pl-8 tabular-nums">
                    {{ $statusConfig['subtitle'] }}
                </p>
            @endif
        </section>

        {{-- Horizontal Booking Progress Tracker --}}
        <section class="border border-border bg-canvas p-6 sm:p-8">
            <div class="grid grid-cols-3 items-start">
                @foreach ($steps as $index => $step)
                    @php
                        $nodeClass = match ($step['state']) {
                            'done' => 'bg-accent text-canvas border-accent',
                            'success' => 'bg-success-surface text-success border-success',
                            'active' => 'bg-surface text-accent border-accent',
                            'danger' => 'bg-danger-surface text-danger border-danger',
                            'muted' => 'bg-surface text-muted border-border',
                            default => 'bg-canvas text-subtle border-border',
                        };
                    @endphp

                    <div class="relative flex flex-col items-center text-center min-w-0 px-2">
                        @if ($index === 1)
                            <div aria-hidden="true" class="absolute top-5 left-0 right-1/2 h-px {{ $connector1Class }}"></div>
                        @elseif ($index === 2)
                            <div aria-hidden="true" class="absolute top-5 left-0 right-1/2 h-px {{ $connector2Class }}"></div>
                        @endif

                        @if ($index === 0)
                            <div aria-hidden="true" class="absolute top-5 left-1/2 right-0 h-px {{ $connector1Class }}"></div>
                        @elseif ($index === 1)
                            <div aria-hidden="true" class="absolute top-5 left-1/2 right-0 h-px {{ $connector2Class }}"></div>
                        @endif

                        <div class="relative z-10 size-10 border flex items-center justify-center shrink-0 transition-colors duration-150 {{ $nodeClass }}">
                            <x-dynamic-component :component="'icons.'.$step['icon']" class="w-4 h-4" />
                        </div>
                        <p class="mt-3 text-label {{ $step['state'] === 'upcoming' ? 'text-muted' : 'text-ink' }}">
                            {{ $step['label'] }}
                        </p>
                        @if ($step['time'])
                            <p class="mt-1 text-caption text-muted truncate max-w-full tabular-nums">
                                {{ $step['time'] }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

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
                                    aria-label="{{ trans_choice('customer.review.star_label', $star, ['count' => $star]) }}"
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
                                    aria-label="{{ trans_choice('customer.review.star_label', $star, ['count' => $star]) }}"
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
