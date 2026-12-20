@props([
    'paginator',
])

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('nav.aria.pagination') }}" {{ $attributes->merge(['class' => 'flex items-center gap-1 tabular-nums']) }}>
        @if ($paginator->onFirstPage())
            <span
                aria-disabled="true"
                aria-label="{{ __('pagination.previous') }}"
                class="inline-flex items-center justify-center size-11 border border-border bg-surface text-subtle cursor-not-allowed"
            >
                <x-icons.chevron-left class="w-4 h-4" />
            </span>
        @else
            <a
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
                aria-label="{{ __('pagination.previous') }}"
                class="inline-flex items-center justify-center size-11 border border-border-strong bg-canvas text-ink hover:border-ink hover:bg-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent transition-colors duration-150"
            >
                <x-icons.chevron-left class="w-4 h-4" />
            </a>
        @endif

        @foreach ($paginator->links()->elements as $element)
            @if (is_string($element))
                <span class="inline-flex items-center justify-center size-11 text-label text-muted select-none">
                    {{ $element }}
                </span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            aria-current="page"
                            class="inline-flex items-center justify-center size-11 border border-ink bg-ink text-canvas text-label"
                        >
                            {{ $page }}
                        </span>
                    @else
                        <a
                            href="{{ $url }}"
                            aria-label="{{ __('nav.aria.go_to_page', ['page' => $page]) }}"
                            class="inline-flex items-center justify-center size-11 border border-transparent text-label text-ink hover:border-border hover:bg-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent transition-colors duration-150"
                        >
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a
                href="{{ $paginator->nextPageUrl() }}"
                rel="next"
                aria-label="{{ __('pagination.next') }}"
                class="inline-flex items-center justify-center size-11 border border-border-strong bg-canvas text-ink hover:border-ink hover:bg-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent transition-colors duration-150"
            >
                <x-icons.chevron-right class="w-4 h-4" />
            </a>
        @else
            <span
                aria-disabled="true"
                aria-label="{{ __('pagination.next') }}"
                class="inline-flex items-center justify-center size-11 border border-border bg-surface text-subtle cursor-not-allowed"
            >
                <x-icons.chevron-right class="w-4 h-4" />
            </span>
        @endif
    </nav>
@endif
