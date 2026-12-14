@props([
    'paginator',
])

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" {{ $attributes->merge(['class' => 'flex items-center gap-1']) }}>
        @if ($paginator->onFirstPage())
            <span
                aria-disabled="true"
                aria-label="{{ __('pagination.previous') }}"
                class="inline-flex items-center justify-center size-11 rounded-md border border-disabled bg-disabled text-disabled cursor-not-allowed"
            >
                <x-icons.chevron-left class="w-4 h-4" />
            </span>
        @else
            <a
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
                aria-label="{{ __('pagination.previous') }}"
                class="inline-flex items-center justify-center size-11 rounded-md border border-input bg-canvas text-primary hover:border-hover hover:bg-subtle focus-visible:outline-none focus-visible:shadow-focus-ring transition-colors"
            >
                <x-icons.chevron-left class="w-4 h-4" />
            </a>
        @endif

        @foreach ($paginator->links()->elements as $element)
            @if (is_string($element))
                <span class="inline-flex items-center justify-center size-11 text-label-m text-secondary select-none">
                    {{ $element }}
                </span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            aria-current="page"
                            class="inline-flex items-center justify-center size-11 rounded-md bg-brand text-on-brand text-label-m"
                        >
                            {{ $page }}
                        </span>
                    @else
                        <a
                            href="{{ $url }}"
                            aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                            class="inline-flex items-center justify-center size-11 rounded-md text-label-m text-primary hover:bg-subtle focus-visible:outline-none focus-visible:shadow-focus-ring transition-colors"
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
                class="inline-flex items-center justify-center size-11 rounded-md border border-input bg-canvas text-primary hover:border-hover hover:bg-subtle focus-visible:outline-none focus-visible:shadow-focus-ring transition-colors"
            >
                <x-icons.chevron-right class="w-4 h-4" />
            </a>
        @else
            <span
                aria-disabled="true"
                aria-label="{{ __('pagination.next') }}"
                class="inline-flex items-center justify-center size-11 rounded-md border border-disabled bg-disabled text-disabled cursor-not-allowed"
            >
                <x-icons.chevron-right class="w-4 h-4" />
            </span>
        @endif
    </nav>
@endif
