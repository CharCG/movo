<x-app-layout :title="__('auth.profile.page_title')">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-12">
        <div class="max-w-2xl mx-auto space-y-8">
            <header>
                <h1 class="text-heading-1 text-ink">{{ __('auth.profile.heading') }}</h1>
                <p class="text-body-m text-muted mt-2">{{ __('auth.profile.subtitle') }}</p>
            </header>

            <div class="border border-border bg-canvas p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="border border-border bg-canvas p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

            <div class="border border-danger/40 bg-canvas p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
