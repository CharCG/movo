<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Movo') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-canvas font-sans text-primary antialiased">
        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2 p-4 gap-4">
            <div class="flex flex-col justify-between px-4 py-4 sm:px-10 lg:px-14">
                <div class="flex items-center justify-between gap-4">
                    <x-ui.back-link :href="route('home')" :label="__('nav.home')" />
                    <x-ui.locale-switcher />
                </div>

                <div class="w-full max-w-[400px] mx-auto my-8">
                    <div class="lg:hidden mb-6">
                        <a href="{{ route('home') }}" class="inline-flex items-center focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm">
                            <x-ui.logo size="md" />
                        </a>
                    </div>

                    {{ $slot }}
                </div>

                <p class="text-caption text-secondary">© {{ date('Y') }} Movo</p>
            </div>

            @isset($brandPanel)
                {{ $brandPanel }}
            @else
                <x-ui.auth-brand-panel />
            @endisset
        </div>
    </body>
</html>
