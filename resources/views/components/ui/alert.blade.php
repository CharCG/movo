@props([
    'tone' => 'danger',
    'title' => null,
    'dismissible' => false,
])

@php
    $styles = [
        'danger' => 'bg-danger-surface text-danger border border-danger/25 border-l-2 border-l-danger',
        'success' => 'bg-success-surface text-success border border-success/25 border-l-2 border-l-success',
        'warning' => 'bg-warning-surface text-warning border border-warning/25 border-l-2 border-l-warning',
        'info' => 'bg-surface text-ink border border-border border-l-2 border-l-accent',
    ];

    $resolvedStyle = $styles[$tone] ?? $styles['danger'];
@endphp

<div
    role="alert"
    @if ($dismissible) x-data="{ open: true }" x-show="open" x-transition:leave="transition-opacity duration-150" x-transition:leave-end="opacity-0" @endif
    {{ $attributes->merge([
        'class' => "flex items-start min-h-12 gap-3 px-4 py-3 text-body-s {$resolvedStyle}",
    ]) }}
>
    <span class="shrink-0 mt-0.5">
        @if ($tone === 'success')
            <x-icons.circle-check class="w-4 h-4" />
        @elseif ($tone === 'info')
            <x-icons.circle-info class="w-4 h-4 text-accent" />
        @else
            <x-icons.circle-exclamation class="w-4 h-4" />
        @endif
    </span>

    <div class="flex-1 min-w-0">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div class="{{ $title ? 'mt-0.5' : 'font-medium' }}">
            {{ $slot }}
        </div>
    </div>

    @if ($dismissible)
        <button
            type="button"
            @click="open = false"
            aria-label="{{ __('nav.aria.dismiss_alert') }}"
            class="shrink-0 -mr-1 -mt-0.5 inline-flex items-center justify-center size-7 hover:opacity-75 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
        >
            <x-icons.x class="w-3.5 h-3.5" />
        </button>
    @endif
</div>
