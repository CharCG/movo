<section>
    <header>
        <h2 class="text-heading-2 text-ink">
            {{ __('auth.profile.password_heading') }}
        </h2>

        <p class="mt-1 text-body-s text-muted">
            {{ __('auth.profile.password_subtitle') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <x-ui.input
            id="update_password_current_password"
            name="current_password"
            type="password"
            :label="__('auth.profile.current_password')"
            :placeholder="__('auth.login.password_placeholder')"
            :error="$errors->updatePassword->first('current_password')"
            autocomplete="current-password"
        />

        <x-ui.input
            id="update_password_password"
            name="password"
            type="password"
            :label="__('auth.profile.new_password')"
            :placeholder="__('auth.register.password_placeholder')"
            :error="$errors->updatePassword->first('password')"
            autocomplete="new-password"
        />

        <x-ui.input
            id="update_password_password_confirmation"
            name="password_confirmation"
            type="password"
            :label="__('auth.register.confirm_password_label')"
            :placeholder="__('auth.register.confirm_password_placeholder')"
            :error="$errors->updatePassword->first('password_confirmation')"
            autocomplete="new-password"
        />

        @if (session('status') === 'password-updated')
            <x-ui.alert tone="success" dismissible>{{ __('nav.common.saved') }}</x-ui.alert>
        @endif

        <x-ui.button type="submit">{{ __('nav.common.save') }}</x-ui.button>
    </form>
</section>
