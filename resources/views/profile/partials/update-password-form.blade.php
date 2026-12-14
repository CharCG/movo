<section>
    <header>
        <h2 class="font-display text-heading-3 text-primary">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-body-s text-secondary">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <x-ui.input
            id="update_password_current_password"
            name="current_password"
            type="password"
            :label="__('Current Password')"
            :error="$errors->updatePassword->first('current_password')"
            autocomplete="current-password"
        />

        <x-ui.input
            id="update_password_password"
            name="password"
            type="password"
            :label="__('New Password')"
            :error="$errors->updatePassword->first('password')"
            autocomplete="new-password"
        />

        <x-ui.input
            id="update_password_password_confirmation"
            name="password_confirmation"
            type="password"
            :label="__('Confirm Password')"
            :error="$errors->updatePassword->first('password_confirmation')"
            autocomplete="new-password"
        />

        <div class="flex items-center gap-4">
            <x-ui.button type="submit">{{ __('Save') }}</x-ui.button>

            @if (session('status') === 'password-updated')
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
