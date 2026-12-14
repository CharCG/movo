@props([
    'role' => 'customer',
    'title' => null,
    'description' => null,
    'href' => '#',
    'selected' => false,
])

@php
    $isVendor = $role === 'vendor';
    $resolvedTitle = $title ?? ($isVendor ? 'Vendor' : 'Customer');
    $resolvedDesc = $description ?? ($isVendor
        ? 'List your venues & courts and manage bookings.'
        : 'Discover sports venues and book slots online.');
    $iconName = $isVendor ? 'store' : 'calendar-check';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'group flex items-center gap-4 min-h-[88px] p-5 rounded-lg border transition-colors focus-visible:outline-none focus-visible:shadow-focus-ring '.($selected
            ? 'bg-brand-subtle border-selected'
            : 'bg-canvas border-subtle hover:bg-brand-subtle hover:border-selected'),
    ]) }}
>
    <span class="size-12 rounded-md bg-brand-subtle text-brand flex items-center justify-center shrink-0">
        <x-dynamic-component :component="'icons.'.$iconName" class="w-5 h-5" />
    </span>

    <span class="flex-1 min-w-0">
        <span class="block font-display text-heading-3 text-primary truncate">{{ $resolvedTitle }}</span>
        <span class="block text-body-s text-secondary mt-0.5">{{ $resolvedDesc }}</span>
    </span>

    <x-icons.chevron-right class="w-4 h-4 text-secondary group-hover:text-brand transition-colors shrink-0" />
</a>
