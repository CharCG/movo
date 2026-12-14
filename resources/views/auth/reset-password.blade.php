<x-guest-layout title="Reset Password — Movo">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-display text-heading-1 text-primary">{{ __('Reset Password') }}</h1>
            <p class="text-body-s text-secondary mt-1.5">
                {{ __('Choose a new password for your Movo account.') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <x-ui.input
                id="email"
                name="email"
                type="email"
                :label="__('Email')"
                :value="old('email', $request->email)"
                required
                autofocus
                autocomplete="username"
            />

            <x-ui.input
                id="password"
                name="password"
                type="password"
                :label="__('Password')"
                required
                autocomplete="new-password"
            />

            <x-ui.input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                :label="__('Confirm Password')"
                required
                autocomplete="new-password"
            />

            <x-ui.button type="submit" class="w-full">
                {{ __('Reset Password') }}
            </x-ui.button>
        </form>
    </div>
</x-guest-layout>
