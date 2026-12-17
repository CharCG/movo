@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

@php
    $checkboxId = $id ?? $name ?? 'checkbox-'.uniqid();
    $isChecked = $name ? (bool) old($name, $checked) : (bool) $checked;
@endphp

<label
    for="{{ $checkboxId }}"
    {{ $attributes->only('class')->merge([
        'class' => 'inline-flex items-center gap-3 min-h-11 select-none '.($disabled ? 'cursor-not-allowed opacity-60' : 'cursor-pointer'),
    ]) }}
>
    <span class="relative inline-flex items-center justify-center shrink-0">
        <input
            id="{{ $checkboxId }}"
            type="checkbox"
            @if ($name) name="{{ $name }}" @endif
            value="{{ $value }}"
            @checked($isChecked)
            @disabled($disabled)
            {{ $attributes->except('class')->merge(['class' => 'sr-only peer']) }}
        />
        <span class="size-5 border border-border-strong bg-canvas flex items-center justify-center transition-colors duration-150 peer-hover:border-ink peer-checked:bg-accent peer-checked:border-accent peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent peer-checked:[&>svg]:opacity-100">
            <x-icons.check class="w-3 h-3 text-canvas opacity-0 transition-opacity duration-150" />
        </span>
    </span>

    @if ($label || $slot->isNotEmpty())
        <span class="text-body-s text-ink">
            {{ $slot->isNotEmpty() ? $slot : $label }}
        </span>
    @endif
</label>
