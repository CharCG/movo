@props([
    'tone' => 'dark',
    'size' => 'md',
])

@php
    $heights = [
        'sm' => 'h-4 w-auto',
        'md' => 'h-6 w-auto',
        'lg' => 'h-7 w-auto',
        'full' => 'w-full h-auto',
    ];
    $src = $tone === 'light' ? 'images/movo-logo-light.svg' : 'images/movo-logo-dark.svg';
    $sizeClass = $heights[$size] ?? $heights['md'];
@endphp

<img
    src="{{ asset($src) }}"
    alt="Movo"
    {{ $attributes->merge(['class' => "{$sizeClass} shrink-0 select-none"]) }}
/>
