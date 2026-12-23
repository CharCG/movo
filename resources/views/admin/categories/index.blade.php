<x-app-layout :title="__('admin.categories.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header class="flex items-center justify-between gap-4">
            <h1 class="text-heading-1 text-ink">{{ __('admin.categories.heading') }}</h1>

            <x-ui.button :href="route('admin.sport-categories.create')" class="shrink-0">
                <x-icons.plus class="w-3.5 h-3.5" />
                <span>{{ __('admin.categories.add_category') }}</span>
            </x-ui.button>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-admin.tabs />

        @if ($categories->isEmpty())
            <div class="border border-border bg-canvas py-12">
                <x-ui.empty-state
                    :title="__('admin.categories.empty_title')"
                    :body="__('admin.categories.empty_body')"
                    icon="court-sport"
                >
                    <x-slot:actions>
                        <x-ui.button :href="route('admin.sport-categories.create')">
                            <x-icons.plus class="w-3.5 h-3.5" />
                            <span>{{ __('admin.categories.add_category') }}</span>
                        </x-ui.button>
                    </x-slot:actions>
                </x-ui.empty-state>
            </div>
        @else
            <div class="border border-border bg-canvas overflow-x-auto">
                <table class="w-full min-w-[600px] text-left border-collapse">
                    <thead>
                        <tr class="border-b border-border bg-surface text-caption uppercase tracking-[0.06em] text-muted">
                            <th scope="col" class="px-5 py-3 font-medium">{{ __('admin.categories.col_category') }}</th>
                            <th scope="col" class="px-5 py-3 font-medium">{{ __('admin.categories.col_slug') }}</th>
                            <th scope="col" class="px-5 py-3 font-medium text-right">{{ __('admin.categories.col_venues') }}</th>
                            <th scope="col" class="px-5 py-3 font-medium w-28"><span class="sr-only">{{ __('nav.common.edit') }}</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-surface/60 transition-colors duration-150">
                                <td class="px-5 py-3.5 align-middle">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="size-9 border border-border bg-surface text-muted flex items-center justify-center shrink-0">
                                            <x-icons.sport :icon="$category->icon" class="w-4 h-4" />
                                        </span>
                                        <span class="text-label text-ink truncate">{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 align-middle text-body-s font-mono text-muted">
                                    {{ $category->slug }}
                                </td>
                                <td class="px-5 py-3.5 align-middle text-right text-body-s text-muted tabular-nums whitespace-nowrap">
                                    {{ __('admin.categories.venues_count', ['count' => $category->venues_count]) }}
                                </td>
                                <td class="px-5 py-3.5 align-middle">
                                    <div class="flex items-center justify-end gap-1">
                                        <x-ui.icon-button
                                            :href="route('admin.sport-categories.edit', $category)"
                                            :label="__('admin.categories.edit_aria', ['name' => $category->name])"
                                        >
                                            <x-icons.pen class="w-3.5 h-3.5" />
                                        </x-ui.icon-button>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.sport-categories.destroy', $category) }}"
                                            onsubmit="return confirm(@js(__('admin.categories.delete_confirm', ['name' => $category->name])))"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.icon-button
                                                type="submit"
                                                variant="danger"
                                                :label="__('admin.categories.delete_aria', ['name' => $category->name])"
                                            >
                                                <x-icons.trash class="w-3.5 h-3.5" />
                                            </x-ui.icon-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
