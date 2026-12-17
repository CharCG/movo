<x-guest-layout :title="__('auth.verify.page_title')">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-heading-1 text-ink">{{ __('auth.verify.heading') }}</h1>
            <p class="text-body-s text-muted mt-2">
                {{ __('auth.verify.subtitle') }}
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <x-ui.alert tone="success">
                {{ __('auth.verify.sent') }}
            </x-ui.alert>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <x-ui.button type="submit">
                    {{ __('auth.verify.resend') }}
                </x-ui.button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-ui.button variant="ghost" type="submit">
                    {{ __('nav.logout') }}
                </x-ui.button>
            </form>
        </div>
    </div>
</x-guest-layout>
