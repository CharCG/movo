@props([
    'headline' => null,
    'benefits' => null,
])

@php
    $resolvedHeadline = $headline ?? __('auth.brand.login_headline');
    $resolvedBenefits = $benefits ?? __('auth.brand.login_benefits');
@endphp

<div {{ $attributes->merge([
    'class' => 'hidden lg:flex flex-col justify-between bg-ink text-canvas relative overflow-hidden p-12 xl:p-16 min-h-screen',
]) }}>
    <img
        src="{{ asset('images/hero-court.jpg') }}"
        alt=""
        aria-hidden="true"
        class="pointer-events-none select-none absolute inset-0 w-full h-full object-cover object-center"
    />
    <div
        aria-hidden="true"
        class="pointer-events-none select-none absolute inset-0"
        style="background: linear-gradient(135deg, rgb(var(--color-ink) / 0.94) 0%, rgb(var(--color-ink) / 0.80) 55%, rgb(var(--color-ink) / 0.58) 100%);"
    ></div>

    <div class="relative z-10">
        <x-ui.logo tone="light" size="md" />
    </div>

    <div class="relative z-10 max-w-md my-auto py-12">
        <h2 class="text-display-m text-canvas">
            {{ $resolvedHeadline }}
        </h2>

        <ul class="mt-8 space-y-4">
            @foreach ($resolvedBenefits as $benefit)
                <li class="border-l border-canvas/30 pl-4 text-body-m text-canvas/85">
                    {{ $benefit }}
                </li>
            @endforeach
        </ul>
    </div>
</div>
