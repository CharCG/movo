@props([
    'role' => 'customer',
    'title' => null,
    'description' => null,
    'href' => '#',
    'selected' => false,
])

@php
    $isVendor = $role === 'vendor';
    $resolvedTitle = $title ?? ($isVendor ? __('auth.register.vendor_title') : __('auth.register.customer_title'));
    $resolvedDesc = $description ?? ($isVendor
        ? __('auth.register.vendor_desc')
        : __('auth.register.customer_desc'));
    $iconName = $isVendor ? 'store' : 'user';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'group flex items-center gap-4 min-h-20 p-6 border transition-colors duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent '.($selected
            ? 'bg-surface border-ink'
            : 'bg-canvas border-border hover:border-ink hover:bg-surface'),
    ]) }}
>
    <span class="size-11 border border-border bg-surface text-ink flex items-center justify-center shrink-0">
        <x-dynamic-component :component="'icons.'.$iconName" class="w-5 h-5" />
    </span>

    <span class="flex-1 min-w-0">
        <span class="block text-heading-3 text-ink truncate">{{ $resolvedTitle }}</span>
        <span class="block text-body-s text-muted mt-0.5">{{ $resolvedDesc }}</span>
    </span>

    <x-icons.chevron-right class="w-4 h-4 text-muted group-hover:text-ink transition-colors duration-150 shrink-0" />
</a>
