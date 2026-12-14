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
        'primary' => 'bg-brand text-on-brand hover:bg-brand-hover active:bg-brand-pressed border border-transparent',
        'secondary' => 'bg-canvas text-primary border border-input hover:border-hover hover:bg-subtle active:bg-muted',
        'danger' => 'bg-danger text-on-brand hover:bg-danger-hover active:bg-danger-pressed border border-transparent',
        'ghost' => 'bg-transparent text-secondary hover:text-primary hover:bg-subtle border border-transparent',
    ];

    $sizes = [
        'sm' => 'h-10 px-4 text-label-m rounded-md gap-2',
        'md' => 'h-12 px-6 text-button-l rounded-md gap-2',
        'lg' => 'h-12 px-6 text-button-l rounded-md gap-2',
    ];

    $isDisabled = $disabled || $loading;
    $variantClass = $isDisabled
        ? 'bg-disabled text-disabled border border-disabled pointer-events-none cursor-not-allowed'
        : ($variants[$variant] ?? $variants['primary']);
    $sizeClass = $sizes[$size] ?? $sizes['md'];

    $baseClass = "relative inline-flex items-center justify-center font-semibold transition duration-150 ease-out active:scale-[0.96] disabled:bg-disabled disabled:text-disabled disabled:border-disabled disabled:pointer-events-none disabled:cursor-not-allowed focus-visible:outline-none focus-visible:shadow-focus-ring whitespace-nowrap select-none {$sizeClass} {$variantClass}";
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
