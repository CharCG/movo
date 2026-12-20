<section
    x-data="{ open: @js($errors->userDeletion->isNotEmpty()) }"
    x-on:keydown.escape.window="open = false"
    class="space-y-5"
>
    <header>
        <h2 class="text-heading-2 text-danger">
            {{ __('auth.profile.delete_heading') }}
        </h2>

        <p class="mt-2 text-body-s text-muted">
            {{ __('auth.profile.delete_subtitle') }}
        </p>
    </header>

    <x-ui.button
        type="button"
        variant="danger"
        x-on:click="open = true"
    >
        {{ __('auth.profile.delete_submit') }}
    </x-ui.button>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
    >
        <div
            class="fixed inset-0 bg-ink/50 transition-opacity duration-150"
            x-on:click="open = false"
        ></div>

        <form
            method="post"
            action="{{ route('profile.destroy') }}"
            class="relative w-full max-w-lg border border-border-strong bg-canvas p-6 sm:p-8 space-y-5"
        >
            @csrf
            @method('delete')

            <div>
                <h2 class="text-heading-3 text-ink">
                    {{ __('auth.profile.delete_confirm_heading') }}
                </h2>

                <p class="mt-2 text-body-s text-muted">
                    {{ __('auth.profile.delete_confirm_subtitle') }}
                </p>
            </div>

            <x-ui.input
                id="delete_account_password"
                name="password"
                type="password"
                :label="__('auth.login.password_label')"
                :placeholder="__('auth.login.password_placeholder')"
                :error="$errors->userDeletion->first('password')"
            />

            <div class="flex justify-end gap-3">
                <x-ui.button type="button" variant="secondary" x-on:click="open = false">
                    {{ __('nav.common.cancel') }}
                </x-ui.button>

                <x-ui.button type="submit" variant="danger">
                    {{ __('auth.profile.delete_submit') }}
                </x-ui.button>
            </div>
        </form>
    </div>
</section>
