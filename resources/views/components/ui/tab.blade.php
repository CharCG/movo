@props([
    'href' => '#',
    'active' => null,
])

@php
    $stateClass = match ($active) {
        true => 'border-selected text-primary',
        false => 'border-transparent text-secondary hover:text-primary',
        default => '',
    };
@endphp

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge([
        'class' => 'inline-flex items-center h-11 px-1 -mb-px text-label-m border-b-2 transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring whitespace-nowrap '.$stateClass,
    ]) }}
>
    {{ $slot }}
</a>
