@php
    $hasFilters = ($filters['q'] ?? '') !== '' || ($filters['status'] ?? '') !== '' || ($filters['sport'] ?? '') !== '';
@endphp

<x-app-layout :title="__('admin.venues.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('admin.venues.heading') }}</h1>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-admin.tabs />

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('admin.venues.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
            <div class="relative flex-1 flex items-center min-w-0">
                <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                    <x-icons.magnifying-glass class="w-4 h-4" />
                </span>
                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] }}"
                    aria-label="{{ __('admin.venues.search_placeholder') }}"
                    placeholder="{{ __('admin.venues.search_placeholder') }}"
                    class="h-11 w-full border border-border-strong bg-canvas pl-10 pr-4 text-body-s text-ink placeholder:text-subtle hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                />
            </div>

            <div class="relative md:w-52 shrink-0 flex items-center">
                <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                    <x-icons.circle-check class="w-3.5 h-3.5" />
                </span>
                <select
                    name="status"
                    onchange="this.form.submit()"
                    aria-label="{{ __('admin.venues.col_status') }}"
                    class="appearance-none bg-none h-11 w-full border border-border-strong bg-canvas pl-10 pr-10 text-body-s text-ink hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                >
                    <option value="">{{ __('admin.venues.all_statuses') }}</option>
                    <option value="active" @selected($filters['status'] === 'active')>{{ __('nav.status.active') }}</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>{{ __('nav.status.inactive') }}</option>
                </select>
                <span class="pointer-events-none absolute right-4 text-muted flex items-center">
                    <x-icons.chevron-down class="w-3.5 h-3.5" />
                </span>
            </div>

            <div class="relative md:w-56 shrink-0 flex items-center">
                <span class="pointer-events-none absolute left-4 text-muted flex items-center">
                    <x-icons.court-sport class="w-4 h-4" />
                </span>
                <select
                    name="sport"
                    onchange="this.form.submit()"
                    aria-label="{{ __('customer.home.sport_label') }}"
                    class="appearance-none bg-none h-11 w-full border border-border-strong bg-canvas pl-10 pr-10 text-body-s text-ink hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent focus:ring-0 transition-colors duration-150"
                >
                    <option value="">{{ __('customer.home.all_sports') }}</option>
                    @foreach ($sportCategories as $category)
                        <option value="{{ $category->slug }}" @selected($filters['sport'] === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute right-4 text-muted flex items-center">
                    <x-icons.chevron-down class="w-3.5 h-3.5" />
                </span>
            </div>
        </form>

        <div class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-border">
                <p class="text-label text-muted tabular-nums">
                    {{ __('admin.venues.results_count', ['count' => $venues->total()]) }}
                </p>

                @if ($hasFilters)
                    <x-ui.text-link :href="route('admin.venues.index')" variant="secondary">
                        {{ __('admin.venues.clear_filters') }}
                    </x-ui.text-link>
                @endif
            </div>

            @if ($venues->isEmpty())
                <div class="border border-border bg-canvas py-12">
                    <x-ui.empty-state
                        :title="__('admin.venues.empty_title')"
                        :body="__('admin.venues.empty_body')"
                        icon="store"
                    />
                </div>
            @else
                <div class="border border-border bg-canvas overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left border-collapse">
                        <thead>
                            <tr class="border-b border-border bg-surface text-caption uppercase tracking-[0.06em] text-muted">
                                <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('admin.venues.col_venue') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('admin.venues.col_vendor') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium text-right whitespace-nowrap">{{ __('admin.venues.col_courts') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium whitespace-nowrap">{{ __('admin.venues.col_status') }}</th>
                                <th scope="col" class="px-5 py-3 font-medium text-right whitespace-nowrap"><span class="sr-only">{{ __('admin.venues.col_action') }}</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($venues as $venue)
                                @php
                                    $href = route('admin.venues.show', $venue);
                                @endphp
                                <tr
                                    onclick="window.location=@js($href)"
                                    class="group cursor-pointer hover:bg-surface transition-colors duration-150"
                                >
                                    <td class="px-5 py-4 align-middle">
                                        <a
                                            href="{{ $href }}"
                                            onclick="event.stopPropagation()"
                                            class="text-label text-ink group-hover:text-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                        >
                                            {{ $venue->name }}
                                        </a>
                                        <p class="text-caption text-muted truncate max-w-[260px]">
                                            {{ collect([$venue->sportCategory?->name, $venue->city])->filter()->implode(' — ') }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-4 align-middle">
                                        <p class="text-label text-ink truncate max-w-[220px]">{{ $venue->vendor?->name ?? '—' }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-middle text-right text-body-s text-muted tabular-nums whitespace-nowrap">
                                        {{ __('admin.venues.courts_count', ['count' => $venue->courts_count]) }}
                                    </td>
                                    <td class="px-5 py-4 align-middle whitespace-nowrap">
                                        <x-ui.badge :status="$venue->is_active ? 'active' : 'inactive'" />
                                    </td>
                                    <td class="px-5 py-4 align-middle text-right whitespace-nowrap" onclick="event.stopPropagation()">
                                        <form method="POST" action="{{ route('admin.venues.update', $venue) }}" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="{{ $venue->is_active ? '0' : '1' }}" />
                                            <x-ui.button
                                                type="submit"
                                                :variant="$venue->is_active ? 'secondary' : 'primary'"
                                                size="sm"
                                            >
                                                {{ $venue->is_active ? __('admin.venues.deactivate') : __('admin.venues.activate') }}
                                            </x-ui.button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-center pt-4">
                    <x-ui.pagination :paginator="$venues" />
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
