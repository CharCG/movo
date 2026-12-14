@props([
    'tone' => 'dark',
    'size' => 'md',
])

@php
    $heights = [
        'sm' => 'h-4',
        'md' => 'h-[26px]',
        'lg' => 'h-7',
    ];
    $src = $tone === 'light' ? 'images/movo-logo-light.svg' : 'images/movo-logo-dark.svg';
    $sizeClass = $heights[$size] ?? $heights['md'];
@endphp

<img
    src="{{ asset($src) }}"
    alt="Movo"
    {{ $attributes->merge(['class' => "{$sizeClass} w-auto shrink-0 select-none"]) }}
/>
