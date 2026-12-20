@php
    $requestedRole = request()->query('role');
    $initialRole = old('role', in_array($requestedRole, ['customer', 'vendor'], true) ? $requestedRole : 'customer');
    $initialStep = ($errors->any() || in_array($requestedRole, ['customer', 'vendor'], true)) ? 'form' : 'choose';

    $roleLabels = [
        'create_customer' => __('auth.register.create_customer'),
        'create_vendor' => __('auth.register.create_vendor'),
        'create_default' => __('auth.register.create_default'),
        'customer_subtitle' => __('auth.register.customer_form_subtitle'),
        'vendor_subtitle' => __('auth.register.vendor_form_subtitle'),
    ];
@endphp

<x-guest-layout :title="__('auth.register.page_title')">
    <x-slot:brandPanel>
        <x-ui.auth-brand-panel
            :headline="__('auth.brand.register_headline')"
            :benefits="__('auth.brand.register_benefits')"
        />
    </x-slot:brandPanel>

    <div
        x-data="{ step: @js($initialStep), role: @js($initialRole), copy: @js($roleLabels) }"
        class="flex flex-col gap-6"
    >
        {{-- Step 1: Role Picker --}}
        <div x-show="step === 'choose'" class="flex flex-col gap-6">
            <div>
                <h1 class="text-heading-1 text-ink">{{ __('auth.register.choose_heading') }}</h1>
                <p class="text-body-s text-muted mt-2">
                    {{ __('auth.register.choose_subtitle') }}
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <x-ui.role-card
                    role="customer"
                    :title="__('auth.register.customer_title')"
                    :description="__('auth.register.customer_desc')"
                    href="{{ route('register', ['role' => 'customer']) }}"
                    @click.prevent="role = 'customer'; step = 'form'"
                />

                <x-ui.role-card
                    role="vendor"
                    :title="__('auth.register.vendor_title')"
                    :description="__('auth.register.vendor_desc')"
                    href="{{ route('register', ['role' => 'vendor']) }}"
                    @click.prevent="role = 'vendor'; step = 'form'"
                />
            </div>

            <p class="text-body-s text-muted text-center">
                {{ __('auth.register.have_account') }}
                <x-ui.text-link :href="route('login')" class="ml-1">{{ __('auth.register.login_link') }}</x-ui.text-link>
            </p>
        </div>

        {{-- Step 2: Account Details Form --}}
        <div x-show="step === 'form'" x-cloak class="flex flex-col gap-6">
            <div>
                <h1
                    class="text-heading-1 text-ink"
                    x-text="role === 'vendor' ? copy.create_vendor : copy.create_customer"
                >
                    {{ __('auth.register.create_default') }}
                </h1>
                <p class="text-body-s text-muted mt-2">
                    <span x-text="role === 'vendor' ? copy.vendor_subtitle : copy.customer_subtitle">
                        {{ __('auth.register.default_form_subtitle') }}
                    </span>
                    <button
                        type="button"
                        @click="step = 'choose'"
                        class="text-label text-accent hover:text-accent-hover hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent ml-1"
                    >
                        {{ __('auth.register.change_role') }}
                    </button>
                </p>
            </div>

            @if ($errors->has('role'))
                <x-ui.alert tone="danger">{{ $errors->first('role') }}</x-ui.alert>
            @endif

            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
                @csrf
                <input type="hidden" name="role" :value="role" />

                <x-ui.input
                    name="name"
                    type="text"
                    :label="__('auth.register.name_label')"
                    :placeholder="__('auth.register.name_placeholder')"
                    required
                    autofocus
                    autocomplete="name"
                />

                <x-ui.input
                    name="phone"
                    type="tel"
                    :label="__('auth.register.phone_label')"
                    :placeholder="__('auth.register.phone_placeholder')"
                    :optional="true"
                    :helper="__('auth.register.phone_helper')"
                    autocomplete="tel"
                />

                <x-ui.input
                    name="email"
                    type="email"
                    :label="__('auth.register.email_label')"
                    :placeholder="__('auth.register.email_placeholder')"
                    required
                    autocomplete="username"
                />

                <x-ui.input
                    name="password"
                    type="password"
                    :label="__('auth.register.password_label')"
                    :placeholder="__('auth.register.password_placeholder')"
                    :helper="__('auth.register.password_helper')"
                    required
                    autocomplete="new-password"
                />

                <x-ui.input
                    name="password_confirmation"
                    type="password"
                    :label="__('auth.register.confirm_password_label')"
                    :placeholder="__('auth.register.confirm_password_placeholder')"
                    required
                    autocomplete="new-password"
                />

                <x-ui.button type="submit" size="lg" class="w-full mt-2">
                    <span>{{ __('auth.register.submit') }}</span>
                    <x-icons.arrow-right class="w-4 h-4" />
                </x-ui.button>
            </form>

            <p class="text-body-s text-muted text-center">
                {{ __('auth.register.have_account') }}
                <x-ui.text-link :href="route('login')" class="ml-1">{{ __('auth.register.login_link') }}</x-ui.text-link>
            </p>
        </div>
    </div>
</x-guest-layout>
