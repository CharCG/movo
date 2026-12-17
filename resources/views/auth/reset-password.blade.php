<x-guest-layout :title="__('auth.reset.page_title')">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-heading-1 text-ink">{{ __('auth.reset.heading') }}</h1>
            <p class="text-body-s text-muted mt-2">
                {{ __('auth.reset.subtitle') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <x-ui.input
                id="email"
                name="email"
                type="email"
                :label="__('auth.login.email_label')"
                :value="old('email', $request->email)"
                required
                autofocus
                autocomplete="username"
            />

            <x-ui.input
                id="password"
                name="password"
                type="password"
                :label="__('auth.login.password_label')"
                required
                autocomplete="new-password"
            />

            <x-ui.input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                :label="__('auth.register.confirm_password_label')"
                required
                autocomplete="new-password"
            />

            <x-ui.button type="submit" size="lg" class="w-full">
                {{ __('auth.reset.submit') }}
            </x-ui.button>
        </form>
    </div>
</x-guest-layout>
