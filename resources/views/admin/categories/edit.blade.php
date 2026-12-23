<x-app-layout :title="__('admin.category_form.edit_page_title', ['name' => $category->name])">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12">
        <div class="max-w-2xl mx-auto space-y-8">
            <header>
                <x-ui.back-link :href="route('admin.sport-categories.index')" :label="__('admin.tabs.categories')" />
                <h1 class="text-heading-1 text-ink mt-2">{{ __('admin.category_form.edit_heading') }}</h1>
            </header>

            @if (session('error'))
                <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
            @endif

            <div class="border border-border bg-canvas p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.sport-categories.update', $category) }}">
                    @csrf
                    @method('PATCH')
                    @include('admin.categories._form', [
                        'category' => $category,
                        'iconOptions' => $iconOptions,
                        'submitLabel' => __('admin.category_form.save_cta'),
                        'cancelHref' => route('admin.sport-categories.index'),
                    ])
                </form>
            </div>

            <div class="border border-danger/40 bg-canvas p-6 sm:p-8 space-y-4">
                <div>
                    <h2 class="text-heading-3 text-ink">{{ __('admin.category_form.danger_heading') }}</h2>
                    <p class="text-body-s text-muted mt-1">{{ __('admin.category_form.danger_body') }}</p>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.sport-categories.destroy', $category) }}"
                    onsubmit="return confirm(@js(__('admin.category_form.delete_confirm', ['name' => $category->name])))"
                >
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="danger">
                        <x-icons.trash class="w-3.5 h-3.5" />
                        <span>{{ __('admin.category_form.delete_cta') }}</span>
                    </x-ui.button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
