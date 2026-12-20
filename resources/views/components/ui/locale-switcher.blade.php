@props([
    'tone' => 'light',
    'variant' => 'bordered',
])

@php
    $current = app()->getLocale();

    $containerClass = match (true) {
        $variant === 'plain' && $tone === 'dark' => 'inline-flex items-center',
        $variant === 'plain' => 'inline-flex items-center',
        $tone === 'dark' => 'inline-flex items-center border border-canvas/30 bg-ink/40',
        default => 'inline-flex items-center border border-border bg-canvas',
    };
@endphp

<div
    {{ $attributes->merge(['class' => $containerClass]) }}
    role="group"
    aria-label="{{ __('nav.aria.language_switcher') }}"
>
    @foreach (['id' => 'ID', 'en' => 'EN'] as $code => $label)
        @if (! $loop->first)
            <span
                aria-hidden="true"
                class="{{ $tone === 'dark' ? 'h-3.5 w-px bg-canvas/25' : 'h-3.5 w-px bg-border' }}"
            ></span>
        @endif

        <form method="POST" action="{{ route('locale.switch', $code) }}" class="inline">
            @csrf
            <button
                type="submit"
                @if ($current === $code) aria-current="true" @endif
                class="h-9 px-3 text-caption font-medium transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent {{ $tone === 'dark'
                    ? ($current === $code ? 'text-canvas font-semibold' : 'text-canvas/65 hover:text-canvas')
                    : ($current === $code ? 'text-ink font-semibold' : 'text-muted hover:text-ink') }}"
            >
                {{ $label }}
            </button>
        </form>
    @endforeach
</div>
