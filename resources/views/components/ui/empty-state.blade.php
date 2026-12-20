@props([
    'title',
    'body' => null,
    'icon' => 'calendar',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center gap-3 p-6']) }}>
    <div class="size-12 border border-border bg-surface text-muted flex items-center justify-center shrink-0">
        @isset($iconSlot)
            {{ $iconSlot }}
        @else
            <x-dynamic-component :component="'icons.'.$icon" class="w-5 h-5 text-current" />
        @endisset
    </div>

    <div class="flex flex-col gap-1 max-w-md">
        <h3 class="text-heading-3 text-ink">{{ $title }}</h3>
        @if ($body)
            <p class="text-body-s text-muted">{{ $body }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="mt-2 flex flex-wrap items-center justify-center gap-3">
            {{ $actions }}
        </div>
    @endisset
</div>
