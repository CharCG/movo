<x-app-layout :title="__('admin.transactions.detail_page_title', ['code' => $booking->booking_code])">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12 space-y-8">
        <x-ui.back-link :href="route('admin.transactions.index')" :label="__('admin.tabs.transactions')" />

        @if (session('success'))
            <x-ui.alert tone="success" dismissible>{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert tone="danger" dismissible>{{ session('error') }}</x-ui.alert>
        @endif

        <x-bookings.progress :booking="$booking" />

        <x-cards.ticket-card :booking="$booking" variant="admin" />

        @if ($booking->review)
            <section class="flex flex-col gap-4 pt-6 border-t border-border">
                <h2 class="text-heading-3 text-ink">{{ __('admin.transactions.review_heading') }}</h2>
                <x-cards.review-card :review="$booking->review" />
            </section>
        @endif
    </div>
</x-app-layout>
