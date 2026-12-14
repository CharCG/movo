@props([
    'tone' => 'danger',
    'title' => null,
    'dismissible' => false,
])

@php
    $styles = [
        'danger' => 'bg-danger-subtle text-danger',
        'success' => 'bg-success-subtle text-success',
        'warning' => 'bg-warning-subtle text-warning',
        'info' => 'bg-brand-subtle text-brand',
    ];

    $resolvedStyle = $styles[$tone] ?? $styles['danger'];
@endphp

<div
    role="alert"
    @if ($dismissible) x-data="{ open: true }" x-show="open" x-transition @endif
    {{ $attributes->merge([
        'class' => "flex items-start min-h-[48px] gap-3 rounded-md px-4 py-3 text-body-s-medium {$resolvedStyle}",
    ]) }}
>
    <span class="shrink-0 mt-0.5">
        @if ($tone === 'success')
            <x-icons.circle-check class="w-4 h-4" />
        @elseif ($tone === 'info')
            <x-icons.circle-info class="w-4 h-4" />
        @else
            <x-icons.circle-exclamation class="w-4 h-4" />
        @endif
    </span>

    <div class="flex-1 min-w-0">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div class="{{ $title ? 'mt-0.5 font-normal' : '' }}">
            {{ $slot }}
        </div>
    </div>

    @if ($dismissible)
        <button
            type="button"
            @click="open = false"
            aria-label="Dismiss alert"
            class="shrink-0 -mr-1 -mt-0.5 inline-flex items-center justify-center size-7 rounded-sm hover:opacity-75 focus-visible:outline-none focus-visible:shadow-focus-ring"
        >
            <x-icons.xmark class="w-3.5 h-3.5" />
        </button>
    @endif
</div>
