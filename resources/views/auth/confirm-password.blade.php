<x-guest-layout title="Confirm Password — Movo">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-display text-heading-1 text-primary">{{ __('Confirm password') }}</h1>
            <p class="text-body-s text-secondary mt-1.5">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="flex flex-col gap-5">
            @csrf

            <x-ui.input
                id="password"
                name="password"
                type="password"
                :label="__('Password')"
                required
                autocomplete="current-password"
            />

            <x-ui.button type="submit" class="w-full">
                {{ __('Confirm') }}
            </x-ui.button>
        </form>
    </div>
</x-guest-layout>
