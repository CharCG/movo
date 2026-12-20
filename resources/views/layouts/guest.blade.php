<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Movo') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-canvas font-sans text-ink antialiased">
        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
            <div class="bg-canvas flex flex-col justify-between px-6 py-6 sm:px-12 lg:px-16">
                <div class="flex items-center justify-between gap-4">
                    <x-ui.back-link :href="route('home')" :label="__('nav.home')" />
                    <x-ui.locale-switcher variant="plain" />
                </div>

                <div class="w-full max-w-[400px] mx-auto my-12">
                    <div class="lg:hidden mb-8">
                        <a href="{{ route('home') }}" class="inline-flex items-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                            <x-ui.logo size="md" />
                        </a>
                    </div>

                    {{ $slot }}
                </div>

                <p class="text-caption text-muted tabular-nums">© {{ date('Y') }} Movo</p>
            </div>

            @isset($brandPanel)
                {{ $brandPanel }}
            @else
                <x-ui.auth-brand-panel />
            @endisset
        </div>
    </body>
</html>
