<x-app-layout :title="__('customer.bookings.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <header>
            <h1 class="text-heading-1 text-ink">{{ __('customer.bookings.heading') }}</h1>
        </header>

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        @if (session('warning'))
            <x-ui.alert tone="warning" dismissible>{{ session('warning') }}</x-ui.alert>
        @endif

        {{-- Tabs --}}
        <div class="border-b border-border flex items-center gap-6">
            <x-ui.tab
                :href="route('customer.bookings.index', ['tab' => 'upcoming'])"
                :active="$tab === 'upcoming'"
                class="tabular-nums"
            >
                {{ __('customer.bookings.tab_upcoming') }} ({{ $upcomingCount }})
            </x-ui.tab>

            <x-ui.tab
                :href="route('customer.bookings.index', ['tab' => 'past'])"
                :active="$tab === 'past'"
                class="tabular-nums"
            >
                {{ __('customer.bookings.tab_past') }} ({{ $pastCount }})
            </x-ui.tab>
        </div>

        {{-- Booking List --}}
        @if ($bookings->isEmpty())
            <div class="border border-border bg-canvas py-12">
                <x-ui.empty-state
                    :title="$tab === 'past' ? __('customer.bookings.empty_past_title') : __('customer.bookings.empty_upcoming_title')"
                    :body="$tab === 'past' ? __('customer.bookings.empty_past_body') : __('customer.bookings.empty_upcoming_body')"
                    icon="calendar"
                >
                    @if ($tab !== 'past')
                        <x-slot:actions>
                            <x-ui.button :href="route('home')">
                                {{ __('customer.bookings.discover_cta') }}
                            </x-ui.button>
                        </x-slot:actions>
                    @endif
                </x-ui.empty-state>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($bookings as $booking)
                    <x-cards.booking-row :booking="$booking" />
                @endforeach
            </div>

            <div class="flex justify-center pt-4">
                <x-ui.pagination :paginator="$bookings" />
            </div>
        @endif
    </div>
</x-app-layout>
