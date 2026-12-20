<x-app-layout :title="__('vendor.booking_detail.page_title', ['code' => $booking->booking_code])">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <x-ui.back-link :href="route('vendor.bookings.index')" :label="__('vendor.tabs.bookings')" />

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        <x-bookings.progress :booking="$booking" />

        <x-cards.ticket-card :booking="$booking" variant="vendor" />

        @if ($booking->review)
            <section class="flex flex-col gap-4 pt-6 border-t border-border">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-heading-3 text-ink">{{ __('vendor.booking_detail.review_heading') }}</h2>
                    <x-ui.text-link :href="route('vendor.reviews.index')">
                        {{ __('vendor.booking_detail.reply_link') }}
                    </x-ui.text-link>
                </div>

                <x-cards.review-card :review="$booking->review" />
            </section>
        @endif
    </div>
</x-app-layout>
