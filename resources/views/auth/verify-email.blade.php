<x-guest-layout title="Verify Email — Movo">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-display text-heading-1 text-primary">{{ __('Verify your email') }}</h1>
            <p class="text-body-s text-secondary mt-1.5">
                {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <x-ui.alert tone="success">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </x-ui.alert>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <x-ui.button type="submit">
                    {{ __('Resend Verification Email') }}
                </x-ui.button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-ui.button variant="ghost" type="submit">
                    {{ __('Log Out') }}
                </x-ui.button>
            </form>
        </div>
    </div>
</x-guest-layout>
