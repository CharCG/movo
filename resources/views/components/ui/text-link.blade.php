@props([
    'href' => '#',
])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center py-3 -my-3 text-label-m text-brand hover:underline focus-visible:underline focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm transition-colors',
    ]) }}
>
    {{ $slot }}
</a>
