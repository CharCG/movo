@props([
    'variant' => 'ghost',
    'label',
    'href' => null,
    'type' => 'button',
    'disabled' => false,
])

@php
    $variants = [
        'ghost' => 'bg-transparent text-secondary hover:text-primary hover:bg-subtle',
        'secondary' => 'bg-canvas text-primary border border-input hover:border-hover hover:bg-subtle',
        'danger' => 'bg-transparent text-danger hover:bg-danger-subtle',
    ];

    $variantClass = $disabled
        ? 'bg-disabled text-disabled border border-disabled pointer-events-none cursor-not-allowed'
        : ($variants[$variant] ?? $variants['ghost']);

    $baseClass = "inline-flex items-center justify-center size-11 rounded-md transition duration-150 ease-out active:scale-[0.96] focus-visible:outline-none focus-visible:shadow-focus-ring shrink-0 {$variantClass}";
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        aria-label="{{ $label }}"
        title="{{ $label }}"
        {{ $attributes->merge(['class' => $baseClass]) }}
        @if ($disabled) aria-disabled="true" tabindex="-1" @endif
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        aria-label="{{ $label }}"
        title="{{ $label }}"
        @disabled($disabled)
        {{ $attributes->merge(['class' => $baseClass]) }}
    >
        {{ $slot }}
    </button>
@endif
