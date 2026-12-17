@props([
    'href' => '#',
    'active' => false,
])

@php
    $stateClass = $active
        ? 'text-ink font-semibold border-b-2 border-ink'
        : 'text-muted hover:text-ink border-b-2 border-transparent font-medium';
@endphp

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge([
        'class' => "inline-flex items-center h-11 px-1 text-body-s transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap {$stateClass}",
    ]) }}
>
    {{ $slot }}
</a>
