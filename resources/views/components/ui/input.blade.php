@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'type' => 'text',
    'value' => null,
    'helper' => null,
    'error' => null,
    'optional' => false,
    'disabled' => false,
    'inputClass' => '',
])

@php
    $inputId = $id ?? $name ?? 'input-'.uniqid();
    $resolvedError = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $describedBy = $resolvedError ? "{$inputId}-error" : ($helper ? "{$inputId}-helper" : null);
    $resolvedValue = $name ? old($name, $value) : $value;

    $borderClass = $resolvedError
        ? 'border-danger focus:border-danger focus:outline focus:outline-1 focus:outline-danger'
        : 'border-border-strong hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent';

    $stateClass = $disabled
        ? 'bg-surface text-subtle border-border cursor-not-allowed'
        : "bg-canvas text-ink {$borderClass}";

    $paddingRight = $type === 'password' ? 'pr-12' : 'pr-4';
@endphp

<div
    @if ($type === 'password') x-data="{ show: false }" @endif
    {{ $attributes->only('class')->merge(['class' => 'flex flex-col gap-2 w-full']) }}
>
    @if ($label)
        <label for="{{ $inputId }}" class="text-label text-ink">
            {{ $label }}
            @if ($optional)
                <span class="font-normal text-muted">({{ __('nav.common.optional') }})</span>
            @endif
        </label>
    @endif

    <div class="relative flex items-center">
        <input
            id="{{ $inputId }}"
            @if ($name) name="{{ $name }}" @endif
            @if ($type === 'password')
                :type="show ? 'text' : 'password'"
            @else
                type="{{ $type }}"
            @endif
            @if (! is_null($resolvedValue) && $type !== 'password') value="{{ $resolvedValue }}" @endif
            @disabled($disabled)
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('class')->merge([
                'class' => "h-11 w-full border pl-4 {$paddingRight} text-body-m placeholder:text-subtle focus:ring-0 transition-colors duration-150 {$stateClass} {$inputClass}",
            ]) }}
        />

        @if ($type === 'password')
            <button
                type="button"
                @click="show = !show"
                :aria-pressed="show.toString()"
                aria-label="{{ __('nav.aria.toggle_password') }}"
                @disabled($disabled)
                class="absolute right-1 inline-flex items-center justify-center size-10 text-muted hover:text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent disabled:opacity-50"
            >
                <span x-show="!show"><x-icons.eye class="w-4 h-4" /></span>
                <span x-show="show" x-cloak><x-icons.eye-slash class="w-4 h-4" /></span>
            </button>
        @endif
    </div>

    @if ($resolvedError)
        <p id="{{ $inputId }}-error" class="flex items-center gap-1.5 text-body-s text-danger">
            <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
            <span>{{ $resolvedError }}</span>
        </p>
    @elseif ($helper)
        <p id="{{ $inputId }}-helper" class="text-caption text-muted">
            {{ $helper }}
        </p>
    @endif
</div>
