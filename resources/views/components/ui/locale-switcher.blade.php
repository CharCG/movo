@php
    $current = app()->getLocale();
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center rounded-sm border border-subtle bg-subtle p-0.5']) }} role="group" aria-label="Language switcher">
    @foreach (['id' => 'ID', 'en' => 'EN'] as $code => $label)
        <form method="POST" action="{{ route('locale.switch', $code) }}" class="inline">
            @csrf
            <button
                type="submit"
                @if ($current === $code) aria-current="true" @endif
                class="h-8 px-2.5 rounded-[6px] text-caption transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring {{ $current === $code ? 'bg-canvas text-primary shadow-sm' : 'text-secondary hover:text-primary' }}"
            >
                {{ $label }}
            </button>
        </form>
    @endforeach
</div>
