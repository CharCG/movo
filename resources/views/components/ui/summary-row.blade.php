@props([
    'label',
    'value',
    'emphasis' => false,
])

<div {{ $attributes->merge([
    'class' => 'flex items-center justify-between gap-4 '.($emphasis ? 'pt-3 border-t border-subtle text-body-m' : 'text-body-s'),
]) }}>
    <span class="{{ $emphasis ? 'font-semibold text-primary' : 'text-secondary' }}">
        {{ $label }}
    </span>
    <span class="{{ $emphasis ? 'font-display text-heading-3 text-primary' : 'font-medium text-primary' }}">
        {{ $slot->isNotEmpty() ? $slot : $value }}
    </span>
</div>
