<x-guest-layout :title="__('auth.forgot.page_title')">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-heading-1 text-ink">{{ __('auth.forgot.heading') }}</h1>
            <p class="text-body-s text-muted mt-2">
                {{ __('auth.forgot.subtitle') }}
            </p>
        </div>

        @if (session('status'))
            <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
            @csrf

            <x-ui.input
                id="email"
                name="email"
                type="email"
                :label="__('auth.login.email_label')"
                :placeholder="__('auth.login.email_placeholder')"
                required
                autofocus
            />

            <x-ui.button type="submit" size="lg" class="w-full">
                {{ __('auth.forgot.submit') }}
            </x-ui.button>
        </form>

        <p class="text-body-s text-muted text-center">
            <x-ui.text-link :href="route('login')">{{ __('auth.forgot.back_to_login') }}</x-ui.text-link>
        </p>
    </div>
</x-guest-layout>
