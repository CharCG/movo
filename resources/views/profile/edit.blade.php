<x-app-layout title="Profile — Movo">
    <x-slot name="header">
        <h1 class="font-display text-heading-2 text-primary">
            {{ __('Profile') }}
        </h1>
    </x-slot>

    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 space-y-6">
        <div class="rounded-xl border border-subtle bg-canvas p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="rounded-xl border border-subtle bg-canvas p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-xl border border-subtle bg-canvas p-6">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
