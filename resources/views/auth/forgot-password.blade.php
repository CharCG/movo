<x-guest-layout title="Forgot Password — Movo">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-display text-heading-1 text-primary">{{ __('Forgot your password?') }}</h1>
            <p class="text-body-s text-secondary mt-1.5">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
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
                :label="__('Email')"
                placeholder="name@email.com"
                required
                autofocus
            />

            <x-ui.button type="submit" class="w-full">
                {{ __('Email Password Reset Link') }}
            </x-ui.button>
        </form>

        <p class="text-body-s text-secondary text-center">
            <x-ui.text-link :href="route('login')">{{ __('Back to log in') }}</x-ui.text-link>
        </p>
    </div>
</x-guest-layout>
