@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'helper' => null,
    'error' => null,
    'optional' => false,
    'disabled' => false,
])

@php
    $selectId = $id ?? $name ?? 'select-'.uniqid();
    $resolvedError = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $describedBy = $resolvedError ? "{$selectId}-error" : ($helper ? "{$selectId}-helper" : null);

    $borderClass = $resolvedError
        ? 'border-[1.5px] border-danger focus:border-danger focus:shadow-focus-ring'
        : 'border border-input hover:border-hover focus:border-focus focus:shadow-focus-ring';

    $stateClass = $disabled
        ? 'bg-disabled text-disabled border border-disabled cursor-not-allowed'
        : "bg-canvas text-primary {$borderClass}";
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'flex flex-col gap-2 w-full']) }}>
    @if ($label)
        <label for="{{ $selectId }}" class="text-label-m text-primary">
            {{ $label }}
            @if ($optional)
                <span class="font-normal text-secondary">({{ __('opsional') }})</span>
            @endif
        </label>
    @endif

    <div class="relative flex items-center">
        <select
            id="{{ $selectId }}"
            @if ($name) name="{{ $name }}" @endif
            @disabled($disabled)
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('class')->merge([
                'class' => "appearance-none bg-none h-12 w-full rounded-md pl-4 pr-10 text-body-m focus:outline-none focus:ring-0 transition-colors {$stateClass}",
            ]) }}
        >
            {{ $slot }}
        </select>

        <span class="pointer-events-none absolute right-3 text-secondary flex items-center">
            <x-icons.chevron-down class="w-4 h-4" />
        </span>
    </div>

    @if ($resolvedError)
        <p id="{{ $selectId }}-error" class="flex items-center gap-1.5 text-body-s text-danger">
            <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
            <span>{{ $resolvedError }}</span>
        </p>
    @elseif ($helper)
        <p id="{{ $selectId }}-helper" class="text-body-s text-secondary">
            {{ $helper }}
        </p>
    @endif
</div>
