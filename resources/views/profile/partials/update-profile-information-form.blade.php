<section>
    <header>
        <h2 class="text-heading-2 text-ink">
            {{ __('auth.profile.info_heading') }}
        </h2>

        <p class="mt-1 text-body-s text-muted">
            {{ __('auth.profile.info_subtitle') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <x-ui.input
            id="name"
            name="name"
            type="text"
            :label="__('auth.profile.name_label')"
            :placeholder="__('auth.register.name_placeholder')"
            :value="$user->name"
            required
            autofocus
            autocomplete="name"
        />

        <x-ui.input
            id="phone"
            name="phone"
            type="tel"
            :label="__('auth.register.phone_label')"
            :placeholder="__('auth.register.phone_placeholder')"
            :value="$user->phone"
            :optional="true"
            :helper="__('auth.register.phone_helper')"
            autocomplete="tel"
        />

        <div>
            <x-ui.input
                id="email"
                name="email"
                type="email"
                :label="__('auth.login.email_label')"
                :placeholder="__('auth.register.email_placeholder')"
                :value="$user->email"
                required
                autocomplete="username"
            />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 space-y-2">
                    <p class="text-body-s text-muted">
                        {{ __('auth.profile.unverified') }}

                        <button
                            form="send-verification"
                            class="text-label text-accent hover:text-accent-hover hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                        >
                            {{ __('auth.profile.resend_verification') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <x-ui.alert tone="success">
                            {{ __('auth.profile.verification_sent') }}
                        </x-ui.alert>
                    @endif
                </div>
            @endif
        </div>

        @if (session('status') === 'profile-updated')
            <x-ui.alert tone="success" dismissible>{{ __('nav.common.saved') }}</x-ui.alert>
        @endif

        <x-ui.button type="submit">{{ __('nav.common.save') }}</x-ui.button>
    </form>
</section>
