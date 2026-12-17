@props([
    'day',
    'date',
    'href' => null,
    'selected' => false,
    'disabled' => false,
    'today' => false,
])

@php
    $stateClass = match (true) {
        $disabled => 'bg-surface text-subtle pointer-events-none cursor-not-allowed',
        $selected => 'bg-accent text-canvas',
        default => 'bg-canvas text-ink hover:bg-surface',
    };

    $baseClass = "w-full py-3 px-1 flex flex-col items-center justify-center gap-1 tabular-nums transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-accent select-none {$stateClass}";
@endphp

@if ($href && ! $disabled)
    <a
        href="{{ $href }}"
        @if ($selected) aria-current="date" @endif
        {{ $attributes->merge(['class' => $baseClass]) }}
    >
        @if ($today)
            <span class="text-[10px] font-medium uppercase tracking-[0.06em] leading-none opacity-85">{{ __('nav.common.today') }}</span>
        @endif
        <span class="text-heading-3 leading-none">{{ $date }}</span>
        <span class="text-[10px] font-medium uppercase tracking-[0.06em] leading-none opacity-75">{{ $day }}</span>
    </a>
@else
    <button
        type="button"
        @disabled($disabled)
        aria-pressed="{{ $selected ? 'true' : 'false' }}"
        {{ $attributes->merge(['class' => $baseClass]) }}
    >
        @if ($today)
            <span class="text-[10px] font-medium uppercase tracking-[0.06em] leading-none opacity-85">{{ __('nav.common.today') }}</span>
        @endif
        <span class="text-heading-3 leading-none">{{ $date }}</span>
        <span class="text-[10px] font-medium uppercase tracking-[0.06em] leading-none opacity-75">{{ $day }}</span>
    </button>
@endif
