<x-app-layout :title="__('admin.category_form.create_page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12">
        <div class="max-w-2xl mx-auto space-y-8">
            <header>
                <x-ui.back-link :href="route('admin.sport-categories.index')" :label="__('admin.tabs.categories')" />
                <h1 class="text-heading-1 text-ink mt-2">{{ __('admin.category_form.create_heading') }}</h1>
            </header>

            <div class="border border-border bg-canvas p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.sport-categories.store') }}">
                    @csrf
                    @include('admin.categories._form', [
                        'category' => null,
                        'iconOptions' => $iconOptions,
                        'submitLabel' => __('admin.category_form.create_cta'),
                        'cancelHref' => route('admin.sport-categories.index'),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
