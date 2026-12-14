<x-guest-layout>
    <x-slot:brandPanel>
        <x-ui.auth-brand-panel
            headline="Your next game starts here."
            :benefits="[
                'See open time slots live',
                'Book and pay in one flow',
                'Keep every booking in one place',
            ]"
        />
    </x-slot:brandPanel>

    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-display text-heading-1 text-primary">Welcome back</h1>
            <p class="text-body-s text-secondary mt-1.5">
                Log in to book a venue or manage yours.
            </p>
        </div>

        @if (session('status'))
            <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
            @csrf

            <x-ui.input
                name="email"
                type="email"
                label="Email"
                placeholder="name@email.com"
                required
                autofocus
                autocomplete="username"
            />

            <x-ui.input
                name="password"
                type="password"
                label="Password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            />

            <div class="flex items-center justify-between gap-4">
                <x-ui.checkbox name="remember" label="Remember me" />

                @if (Route::has('password.request'))
                    <x-ui.text-link :href="route('password.request')">
                        Forgot password?
                    </x-ui.text-link>
                @endif
            </div>

            <x-ui.button type="submit" class="w-full">
                Log in
            </x-ui.button>
        </form>

        <p class="text-body-s text-secondary text-center">
            Don't have an account?
            <x-ui.text-link :href="route('register')" class="ml-1">Sign up</x-ui.text-link>
        </p>
    </div>
</x-guest-layout>
