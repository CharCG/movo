@props([
    'label',
    'value',
    'emphasis' => false,
])

<div {{ $attributes->merge([
    'class' => 'flex items-center justify-between gap-4 '.($emphasis ? 'pt-4 border-t border-border text-body-m' : 'text-body-s'),
]) }}>
    <span class="{{ $emphasis ? 'font-semibold text-ink' : 'text-muted' }}">
        {{ $label }}
    </span>
    <span class="tabular-nums {{ $emphasis ? 'text-heading-3 text-ink' : 'font-medium text-ink' }}">
        {{ $slot->isNotEmpty() ? $slot : $value }}
    </span>
</div>
