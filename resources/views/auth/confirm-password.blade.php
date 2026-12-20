<x-guest-layout :title="__('auth.confirm.page_title')">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-heading-1 text-ink">{{ __('auth.confirm.heading') }}</h1>
            <p class="text-body-s text-muted mt-2">
                {{ __('auth.confirm.subtitle') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="flex flex-col gap-5">
            @csrf

            <x-ui.input
                id="password"
                name="password"
                type="password"
                :label="__('auth.login.password_label')"
                :placeholder="__('auth.login.password_placeholder')"
                required
                autocomplete="current-password"
            />

            <x-ui.button type="submit" size="lg" class="w-full">
                {{ __('auth.confirm.submit') }}
            </x-ui.button>
        </form>
    </div>
</x-guest-layout>
