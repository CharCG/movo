@props([
    'href' => '/',
    'label' => 'Back',
])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-2 min-h-[44px] pr-2 text-body-s-medium text-secondary hover:text-primary focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm transition-colors',
    ]) }}
>
    <x-icons.arrow-left class="w-4 h-4" />
    <span>{{ $slot->isNotEmpty() ? $slot : $label }}</span>
</a>
