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
        'class' => 'inline-flex items-center gap-3 min-h-[44px] select-none '.($disabled ? 'cursor-not-allowed opacity-60' : 'cursor-pointer'),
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
        <span class="size-5 rounded-[6px] border-[1.5px] border-input bg-canvas flex items-center justify-center transition-colors peer-hover:border-hover peer-checked:bg-brand peer-checked:border-selected peer-focus-visible:shadow-focus-ring peer-checked:[&>svg]:opacity-100">
            <x-icons.check class="w-3 h-3 text-on-brand opacity-0 transition-opacity" />
        </span>
    </span>

    @if ($label || $slot->isNotEmpty())
        <span class="text-body-s text-primary">
            {{ $slot->isNotEmpty() ? $slot : $label }}
        </span>
    @endif
</label>
