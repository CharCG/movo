@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'loading' => false,
    'disabled' => false,
])

@php
    $variants = [
        'primary' => 'bg-accent text-canvas border border-accent hover:bg-accent-hover hover:border-accent-hover',
        'secondary' => 'bg-canvas text-ink border border-border-strong hover:border-ink hover:bg-surface',
        'white' => 'bg-canvas text-ink border border-canvas hover:bg-surface',
        'danger' => 'bg-danger text-canvas border border-danger hover:bg-danger/90',
        'ghost' => 'bg-transparent text-muted border border-transparent hover:text-ink hover:bg-surface',
    ];

    $sizes = [
        'sm' => 'h-10 px-4 text-label gap-2',
        'md' => 'h-11 px-5 text-label gap-2',
        'lg' => 'h-12 px-6 text-body-m font-medium gap-2',
    ];

    $isDisabled = $disabled || $loading;
    $variantClass = $isDisabled
        ? 'bg-surface text-subtle border border-border pointer-events-none cursor-not-allowed'
        : ($variants[$variant] ?? $variants['primary']);
    $sizeClass = $sizes[$size] ?? $sizes['md'];

    $baseClass = "relative inline-flex items-center justify-center font-medium transition-colors duration-150 disabled:bg-surface disabled:text-subtle disabled:border-border disabled:pointer-events-none disabled:cursor-not-allowed focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap select-none {$sizeClass} {$variantClass}";
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $baseClass]) }}
        @if ($isDisabled) aria-disabled="true" tabindex="-1" @endif
        @if ($loading) aria-busy="true" @endif
    >
        @if ($loading)
            <span class="invisible inline-flex items-center gap-2">{{ $slot }}</span>
            <span class="absolute inset-0 flex items-center justify-center">
                <x-icons.circle-notch class="w-4 h-4 animate-spin" />
            </span>
        @else
            {{ $slot }}
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $baseClass]) }}
        @disabled($isDisabled)
        @if ($loading) aria-busy="true" @endif
    >
        @if ($loading)
            <span class="invisible inline-flex items-center gap-2">{{ $slot }}</span>
            <span class="absolute inset-0 flex items-center justify-center">
                <x-icons.circle-notch class="w-4 h-4 animate-spin" />
            </span>
        @else
            {{ $slot }}
        @endif
    </button>
@endif
