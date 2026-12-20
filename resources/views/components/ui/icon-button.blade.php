@props([
    'variant' => 'ghost',
    'label',
    'href' => null,
    'type' => 'button',
    'disabled' => false,
])

@php
    $variants = [
        'ghost' => 'bg-transparent text-muted border border-transparent hover:text-ink hover:bg-surface',
        'secondary' => 'bg-canvas text-ink border border-border-strong hover:border-ink hover:bg-surface',
        'danger' => 'bg-transparent text-danger border border-transparent hover:bg-danger-surface',
    ];

    $variantClass = $disabled
        ? 'bg-surface text-subtle border border-border pointer-events-none cursor-not-allowed'
        : ($variants[$variant] ?? $variants['ghost']);

    $baseClass = "inline-flex items-center justify-center size-11 transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent shrink-0 {$variantClass}";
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
