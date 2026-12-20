@props([
    'href' => '#',
    'variant' => 'brand',
])

@php
    $colorClass = $variant === 'secondary' ? 'text-muted hover:text-ink' : 'text-accent hover:text-accent-hover';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => "inline-flex items-center py-2 -my-2 text-label {$colorClass} hover:underline focus-visible:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent transition-colors duration-150",
    ]) }}
>
    {{ $slot }}
</a>
