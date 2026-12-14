@php
    $requestedRole = request()->query('role');
    $initialRole = old('role', in_array($requestedRole, ['customer', 'vendor'], true) ? $requestedRole : 'customer');
    $initialStep = ($errors->any() || in_array($requestedRole, ['customer', 'vendor'], true)) ? 'form' : 'choose';
@endphp

<x-guest-layout>
    <x-slot:brandPanel>
        <x-ui.auth-brand-panel
            headline="Find a venue, book it without the hassle."
            :benefits="[
                'Compare sports venues and locations',
                'Pick an hour that is still open',
                'Get your booking confirmed right away',
            ]"
        />
    </x-slot:brandPanel>

    <div
        x-data="{ step: @js($initialStep), role: @js($initialRole) }"
        class="flex flex-col gap-6"
    >
        {{-- Step 1: Role picker --}}
        <div x-show="step === 'choose'" class="flex flex-col gap-6">
            <div>
                <h1 class="font-display text-heading-1 text-primary">How will you use Movo?</h1>
                <p class="text-body-s text-secondary mt-1.5">
                    Your account features depend on this role.
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <x-ui.role-card
                    role="customer"
                    title="Customer"
                    description="Find open venues and book a time to play."
                    href="{{ route('register', ['role' => 'customer']) }}"
                    @click.prevent="role = 'customer'; step = 'form'"
                />

                <x-ui.role-card
                    role="vendor"
                    title="Vendor"
                    description="List your venues, set court prices, and take bookings."
                    href="{{ route('register', ['role' => 'vendor']) }}"
                    @click.prevent="role = 'vendor'; step = 'form'"
                />
            </div>

            <p class="text-body-s text-secondary text-center">
                Already have an account?
                <x-ui.text-link :href="route('login')" class="ml-1">Log in</x-ui.text-link>
            </p>
        </div>

        {{-- Step 2: Account details form --}}
        <div x-show="step === 'form'" x-cloak class="flex flex-col gap-6">
            <div>
                <h1
                    class="font-display text-heading-1 text-primary"
                    x-text="role === 'vendor' ? 'Create a vendor account' : 'Create a customer account'"
                >
                    Create an account
                </h1>
                <p class="text-body-s text-secondary mt-1.5">
                    <span x-text="role === 'vendor' ? 'Fill in your details to access the vendor dashboard.' : 'Fill in your details to start booking.'">
                        Fill in your details to get started.
                    </span>
                    <button
                        type="button"
                        @click="step = 'choose'"
                        class="text-label-m text-brand hover:underline focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm ml-1"
                    >
                        Change role
                    </button>
                </p>
            </div>

            @if ($errors->any())
                <x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert>
            @endif

            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="role" :value="role" />

                <x-ui.input
                    name="name"
                    type="text"
                    label="Full name"
                    placeholder="e.g. Budi Santoso"
                    required
                    autofocus
                    autocomplete="name"
                />

                <x-ui.input
                    name="phone"
                    type="tel"
                    label="WhatsApp number"
                    placeholder="081234567890"
                    :optional="true"
                    helper="For booking confirmations and reminders."
                    autocomplete="tel"
                />

                <x-ui.input
                    name="email"
                    type="email"
                    label="Email"
                    placeholder="name@email.com"
                    required
                    autocomplete="username"
                />

                <x-ui.input
                    name="password"
                    type="password"
                    label="Password"
                    placeholder="Create a password"
                    helper="At least 8 characters."
                    required
                    autocomplete="new-password"
                />

                <x-ui.input
                    name="password_confirmation"
                    type="password"
                    label="Confirm password"
                    placeholder="Repeat your password"
                    required
                    autocomplete="new-password"
                />

                <x-ui.button type="submit" class="w-full mt-2">
                    Create account
                </x-ui.button>
            </form>

            <p class="text-body-s text-secondary text-center">
                Already have an account?
                <x-ui.text-link :href="route('login')" class="ml-1">Log in</x-ui.text-link>
            </p>
        </div>
    </div>
</x-guest-layout>
