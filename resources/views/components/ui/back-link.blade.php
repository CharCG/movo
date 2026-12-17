@props([
    'href' => '/',
    'label' => null,
])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-2 min-h-11 pr-2 text-label text-muted hover:text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent transition-colors duration-150',
    ]) }}
>
    <x-icons.arrow-left class="w-4 h-4" />
    <span>{{ $slot->isNotEmpty() ? $slot : ($label ?? __('nav.common.back')) }}</span>
</a>
