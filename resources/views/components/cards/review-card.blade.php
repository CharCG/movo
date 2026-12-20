@props([
    'review' => null,
    'authorName' => null,
    'date' => null,
    'rating' => null,
    'comment' => null,
    'vendorReply' => null,
])

@php
    $resolvedAuthor = $authorName ?? $review?->user?->name ?? __('nav.common.customer_fallback');
    $resolvedDate = $date ?? $review?->created_at?->locale(app()->getLocale())->diffForHumans();
    $resolvedRating = max(0, min(5, (int) ($rating ?? $review?->rating ?? 0)));
    $resolvedComment = $comment ?? $review?->comment;
    $resolvedReply = $vendorReply ?? $review?->vendor_reply;
@endphp

<article {{ $attributes->merge([
    'class' => 'bg-canvas border border-border flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-border',
]) }}>
    {{-- Col 1: Profile, Time & Rating --}}
    <div class="md:w-64 lg:w-72 shrink-0 p-5 sm:p-6 flex flex-col justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <x-ui.avatar :name="$resolvedAuthor" size="sm" />
            <div class="min-w-0">
                <p class="text-label text-ink truncate">{{ $resolvedAuthor }}</p>
                @if ($resolvedDate)
                    <p class="text-caption text-subtle truncate tabular-nums">{{ $resolvedDate }}</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2">
            <div class="inline-flex items-center gap-0.5 shrink-0" aria-label="{{ __('nav.aria.stars_out_of_five', ['rating' => $resolvedRating]) }}">
                @for ($star = 1; $star <= 5; $star++)
                    <x-icons.star class="w-3.5 h-3.5 {{ $star <= $resolvedRating ? '' : 'text-border' }}" />
                @endfor
            </div>
            <span class="text-label text-ink tabular-nums">{{ number_format($resolvedRating, 1) }}</span>
        </div>
    </div>

    {{-- Col 2: Comment (+ Vendor Reply if any) --}}
    <div class="flex-1 min-w-0 p-5 sm:p-6 flex flex-col justify-center gap-4">
        @if ($resolvedComment)
            <p class="text-body-m text-ink leading-relaxed">{{ $resolvedComment }}</p>
        @else
            <p class="text-body-s text-subtle">—</p>
        @endif

        @if ($resolvedReply)
            <div class="bg-surface border-l-2 border-accent p-4">
                <p class="text-caption text-accent mb-1">{{ __('customer.venue_detail.vendor_reply') }}</p>
                <p class="text-body-s text-muted">{{ $resolvedReply }}</p>
            </div>
        @endif
    </div>

    {{-- Col 3: Optional Actions --}}
    @isset($actions)
        <div class="md:w-44 lg:w-48 shrink-0 p-5 sm:p-6 bg-surface flex md:flex-col items-center md:items-stretch justify-end md:justify-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</article>
