@props([
    'time',
    'state' => 'available',
    'name' => null,
    'value' => null,
])

@php
    $isUnavailable = in_array($state, ['booked', 'past', 'disabled'], true);
    $isSelected = $state === 'selected';

    $stateClass = match (true) {
        $isUnavailable => 'bg-muted border border-subtle text-disabled line-through cursor-not-allowed',
        $isSelected => 'bg-brand border border-selected text-on-brand',
        default => 'bg-canvas border border-input text-primary hover:border-selected hover:bg-brand-subtle',
    };
@endphp

<button
    type="button"
    @if ($name) data-slot-name="{{ $name }}" @endif
    @if ($value) data-slot-value="{{ $value }}" @endif
    @disabled($isUnavailable)
    aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
    {{ $attributes->merge([
        'class' => "inline-flex items-center justify-center h-11 min-w-[80px] px-2.5 rounded-sm text-label-m transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring select-none {$stateClass}",
    ]) }}
>
    {{ $slot->isNotEmpty() ? $slot : $time }}
</button>
