@props([
    'headline' => 'Your next game starts here.',
    'benefits' => [
        'See open time slots live',
        'Book and pay in one flow',
        'Keep every booking in one place',
    ],
])

<div {{ $attributes->merge([
    'class' => 'hidden lg:flex flex-col justify-between rounded-xl bg-brand-panel p-10 text-on-brand relative overflow-hidden min-h-[700px]',
]) }}>
    <div class="relative z-10">
        <x-ui.logo tone="light" size="lg" />

        <h2 class="font-display text-display-m leading-tight mt-8 max-w-md">
            {{ $headline }}
        </h2>

        <ul class="mt-5 space-y-3 text-body-m text-on-brand/95">
            @foreach ($benefits as $benefit)
                <li class="flex items-center gap-2.5">
                    <x-icons.circle-check class="w-4 h-4 text-on-brand shrink-0" />
                    <span>{{ $benefit }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- <div class="relative z-10 mt-12 flex flex-col gap-4 select-none pointer-events-none" aria-hidden="true">
        <div class="self-end bg-canvas text-primary rounded-lg shadow-overlay px-3.5 py-2.5 flex items-center gap-2.5 border border-subtle max-w-[220px]">
            <span class="size-7 rounded-full bg-success-subtle text-success flex items-center justify-center shrink-0">
                <x-icons.circle-check class="w-3.5 h-3.5" />
            </span>
            <div class="min-w-0">
                <p class="text-caption font-semibold text-primary truncate">Payment received</p>
                <p class="text-caption text-secondary truncate">Court A · 2 hours</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 items-end">
            <div class="bg-canvas text-primary rounded-lg shadow-overlay p-4 border border-subtle">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <x-ui.badge tone="success">Confirmed</x-ui.badge>
                    <span class="text-label-m text-primary">Rp300.000</span>
                </div>
                <p class="font-display text-heading-3 text-primary">Futsal · Court A</p>
                <div class="mt-2.5 space-y-1.5 text-caption text-secondary">
                    <p class="flex items-center gap-1.5">
                        <x-icons.calendar-days class="w-3.5 h-3.5 shrink-0" />
                        <span>Sat, Dec 20 · 19:00–21:00</span>
                    </p>
                    <p class="flex items-center gap-1.5">
                        <x-icons.location-dot class="w-3.5 h-3.5 shrink-0" />
                        <span class="truncate">Senayan Futsal Hub, Jakarta</span>
                    </p>
                </div>
            </div>

            <div class="bg-canvas text-primary rounded-lg shadow-overlay p-4 border border-subtle">
                <p class="flex items-center gap-1.5 text-caption font-semibold text-primary mb-2.5">
                    <x-icons.clock class="w-3.5 h-3.5 text-brand" />
                    <span>Today's schedule</span>
                </p>
                <div class="grid grid-cols-4 gap-1.5">
                    <x-ui.slot-chip time="16:00" state="booked" class="!min-w-0 !h-9 !px-0 !text-caption" />
                    <x-ui.slot-chip time="17:00" state="available" class="!min-w-0 !h-9 !px-0 !text-caption" />
                    <x-ui.slot-chip time="18:00" state="selected" class="!min-w-0 !h-9 !px-0 !text-caption" />
                    <x-ui.slot-chip time="19:00" state="available" class="!min-w-0 !h-9 !px-0 !text-caption" />
                </div>
            </div>
        </div>
    </div> --}}
</div>
