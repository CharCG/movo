<x-app-layout :title="__('vendor.venues.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header class="flex items-center justify-between gap-4">
            <h1 class="text-heading-1 text-ink">{{ __('vendor.venues.heading') }}</h1>

            <x-ui.button :href="route('vendor.venues.create')" class="shrink-0">
                <x-icons.plus class="w-3.5 h-3.5" />
                <span>{{ __('vendor.venues.add_venue') }}</span>
            </x-ui.button>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <x-vendor.tabs />

        @if ($venues->isEmpty())
            <div class="border border-border bg-canvas py-12">
                <x-ui.empty-state
                    :title="__('vendor.venues.empty_title')"
                    :body="__('vendor.venues.empty_body')"
                    icon="store"
                >
                    <x-slot:actions>
                        <x-ui.button :href="route('vendor.venues.create')">
                            <x-icons.plus class="w-3.5 h-3.5" />
                            <span>{{ __('vendor.venues.add_venue') }}</span>
                        </x-ui.button>
                    </x-slot:actions>
                </x-ui.empty-state>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($venues as $venue)
                    <x-cards.venue-row
                        :venue="$venue"
                        :is-managing="$activeVenue && $activeVenue->id === $venue->id"
                        :show-managing-badge="$venues->count() > 1"
                    />
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
