@props([
    'review' => null,
    'authorName' => null,
    'date' => null,
    'rating' => null,
    'comment' => null,
    'vendorReply' => null,
    'venueName' => null,
])

@php
    $resolvedAuthor = $authorName ?? $review?->user?->name ?? 'Customer';
    $resolvedDate = $date ?? $review?->created_at?->diffForHumans();
    $resolvedRating = max(0, min(5, (int) ($rating ?? $review?->rating ?? 0)));
    $resolvedComment = $comment ?? $review?->comment;
    $resolvedReply = $vendorReply ?? $review?->vendor_reply;
@endphp

<article {{ $attributes->merge([
    'class' => 'flex flex-col gap-3 p-5 rounded-lg bg-canvas border border-subtle',
]) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <x-ui.avatar :name="$resolvedAuthor" size="sm" />
            <div class="min-w-0">
                <p class="text-label-m text-primary truncate">{{ $resolvedAuthor }}</p>
                <p class="text-caption text-secondary truncate">
                    {{ collect([$venueName, $resolvedDate])->filter()->implode(' · ') }}
                </p>
            </div>
        </div>

        <div class="inline-flex items-center gap-0.5 shrink-0" aria-label="{{ $resolvedRating }} out of 5 stars">
            @for ($star = 1; $star <= 5; $star++)
                <x-icons.star class="w-3.5 h-3.5 {{ $star <= $resolvedRating ? 'text-warning' : 'text-disabled' }}" />
            @endfor
        </div>
    </div>

    @if ($resolvedComment)
        <p class="text-body-s text-primary leading-relaxed">{{ $resolvedComment }}</p>
    @endif

    @if ($resolvedReply)
        <div class="rounded-md bg-subtle p-3.5 border border-subtle">
            <p class="text-caption text-brand mb-1">Vendor reply</p>
            <p class="text-body-s text-secondary">{{ $resolvedReply }}</p>
        </div>
    @endif

    @isset($actions)
        <div class="flex items-center justify-end gap-2 pt-1">
            {{ $actions }}
        </div>
    @endisset
</article>
