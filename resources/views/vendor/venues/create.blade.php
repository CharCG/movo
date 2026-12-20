<x-app-layout :title="__('vendor.venue_form.create_page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12">
        <div class="max-w-2xl mx-auto space-y-8">
            <header>
                <x-ui.back-link :href="route('vendor.venues.index')" :label="__('vendor.tabs.venues')" />
                <h1 class="text-heading-1 text-ink mt-2">{{ __('vendor.venue_form.create_heading') }}</h1>
            </header>

            <div class="border border-border bg-canvas p-6 sm:p-8">
                <form method="POST" action="{{ route('vendor.venues.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('vendor.venues._form', [
                        'venue' => null,
                        'sportCategories' => $sportCategories,
                        'submitLabel' => __('vendor.venue_form.create_cta'),
                        'cancelHref' => route('vendor.venues.index'),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
