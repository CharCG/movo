<x-guest-layout :title="__('auth.login.page_title')">
    <x-slot:brandPanel>
        <x-ui.auth-brand-panel
            :headline="__('auth.brand.login_headline')"
            :benefits="__('auth.brand.login_benefits')"
        />
    </x-slot:brandPanel>

    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-heading-1 text-ink">{{ __('auth.login.heading') }}</h1>
            <p class="text-body-s text-muted mt-2">
                {{ __('auth.login.subtitle') }}
            </p>
        </div>

        @if (session('status'))
            <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
            @csrf

            <x-ui.input
                name="email"
                type="email"
                :label="__('auth.login.email_label')"
                :placeholder="__('auth.login.email_placeholder')"
                required
                autofocus
                autocomplete="username"
            />

            <x-ui.input
                name="password"
                type="password"
                :label="__('auth.login.password_label')"
                :placeholder="__('auth.login.password_placeholder')"
                required
                autocomplete="current-password"
            />

            <div class="flex items-center justify-between gap-4">
                <x-ui.checkbox name="remember" :label="__('auth.login.remember')" />

                @if (Route::has('password.request'))
                    <x-ui.text-link :href="route('password.request')">
                        {{ __('auth.login.forgot_password') }}
                    </x-ui.text-link>
                @endif
            </div>

            <x-ui.button type="submit" size="lg" class="w-full">
                <span>{{ __('auth.login.submit') }}</span>
                <x-icons.arrow-right class="w-4 h-4" />
            </x-ui.button>
        </form>

        <p class="text-body-s text-muted text-center">
            {{ __('auth.login.no_account') }}
            <x-ui.text-link :href="route('register')" class="ml-1">{{ __('auth.login.signup_link') }}</x-ui.text-link>
        </p>
    </div>
</x-guest-layout>
