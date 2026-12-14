<section
    x-data="{ open: @js($errors->userDeletion->isNotEmpty()) }"
    x-on:keydown.escape.window="open = false"
    class="space-y-6"
>
    <header>
        <h2 class="font-display text-heading-3 text-primary">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-body-s text-secondary">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <x-ui.button
        type="button"
        variant="danger"
        x-on:click="open = true"
    >
        {{ __('Delete Account') }}
    </x-ui.button>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
    >
        <div
            class="fixed inset-0 bg-black/40 transition-opacity"
            x-on:click="open = false"
        ></div>

        <form
            method="post"
            action="{{ route('profile.destroy') }}"
            class="relative w-full max-w-lg rounded-xl border border-subtle bg-canvas p-6 shadow-overlay space-y-5"
        >
            @csrf
            @method('delete')

            <div>
                <h2 class="font-display text-heading-3 text-primary">
                    {{ __('Are you sure you want to delete your account?') }}
                </h2>

                <p class="mt-1.5 text-body-s text-secondary">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>
            </div>

            <x-ui.input
                id="delete_account_password"
                name="password"
                type="password"
                :label="__('Password')"
                :placeholder="__('Password')"
                :error="$errors->userDeletion->first('password')"
            />

            <div class="flex justify-end gap-3">
                <x-ui.button type="button" variant="secondary" x-on:click="open = false">
                    {{ __('Cancel') }}
                </x-ui.button>

                <x-ui.button type="submit" variant="danger">
                    {{ __('Delete Account') }}
                </x-ui.button>
            </div>
        </form>
    </div>
</section>
