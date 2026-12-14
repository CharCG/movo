@props([
    'day',
    'date',
    'href' => null,
    'selected' => false,
    'disabled' => false,
])

@php
    $stateClass = match (true) {
        $disabled => 'bg-muted border border-subtle text-disabled pointer-events-none cursor-not-allowed',
        $selected => 'bg-brand border border-selected text-on-brand',
        default => 'bg-canvas border border-input text-primary hover:border-selected hover:bg-brand-subtle',
    };

    $baseClass = "inline-flex flex-col items-center justify-center gap-0.5 w-[60px] h-[68px] rounded-md transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring shrink-0 select-none {$stateClass}";
@endphp

@if ($href && ! $disabled)
    <a
        href="{{ $href }}"
        @if ($selected) aria-current="date" @endif
        {{ $attributes->merge(['class' => $baseClass]) }}
    >
        <span class="text-caption">{{ $day }}</span>
        <span class="font-display text-heading-3 leading-none">{{ $date }}</span>
    </a>
@else
    <button
        type="button"
        @disabled($disabled)
        aria-pressed="{{ $selected ? 'true' : 'false' }}"
        {{ $attributes->merge(['class' => $baseClass]) }}
    >
        <span class="text-caption">{{ $day }}</span>
        <span class="font-display text-heading-3 leading-none">{{ $date }}</span>
    </button>
@endif
