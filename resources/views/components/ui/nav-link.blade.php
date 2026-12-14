@props([
    'href' => '#',
    'active' => false,
])

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge([
        'class' => 'inline-flex items-center h-11 px-1 text-body-m transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring whitespace-nowrap '.($active
            ? 'text-brand font-semibold'
            : 'text-secondary hover:text-primary font-medium'),
    ]) }}
>
    {{ $slot }}
</a>
