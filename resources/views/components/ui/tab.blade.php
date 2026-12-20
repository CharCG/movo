@props([
    'href' => '#',
    'active' => null,
])

@php
    $stateClass = match ($active) {
        true => 'border-ink text-ink',
        false => 'border-transparent text-muted hover:text-ink',
        default => '',
    };
@endphp

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge([
        'class' => 'inline-flex items-center h-11 px-1 -mb-px text-label border-b-2 transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent whitespace-nowrap '.$stateClass,
    ]) }}
>
    {{ $slot }}
</a>
