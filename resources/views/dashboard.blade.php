<x-app-layout title="Dashboard — Movo">
    <x-slot name="header">
        <h1 class="font-display text-heading-2 text-primary">
            {{ __('Dashboard') }}
        </h1>
    </x-slot>

    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8">
        <div class="rounded-xl border border-subtle bg-canvas p-6 text-body-m text-primary">
            {{ __("You're logged in!") }}
        </div>
    </div>
</x-app-layout>
