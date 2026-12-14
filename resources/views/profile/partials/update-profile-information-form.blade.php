<section>
    <header>
        <h2 class="font-display text-heading-3 text-primary">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-body-s text-secondary">
            {{ __("Update your account's profile information and email address.") }}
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
            :label="__('Name')"
            :value="$user->name"
            required
            autofocus
            autocomplete="name"
        />

        <div>
            <x-ui.input
                id="email"
                name="email"
                type="email"
                :label="__('Email')"
                :value="$user->email"
                required
                autocomplete="username"
            />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 space-y-2">
                    <p class="text-body-s text-secondary">
                        {{ __('Your email address is unverified.') }}

                        <button
                            form="send-verification"
                            class="text-label-m text-brand hover:underline focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm"
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <x-ui.alert tone="success">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </x-ui.alert>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-ui.button type="submit">{{ __('Save') }}</x-ui.button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-body-s text-secondary"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
