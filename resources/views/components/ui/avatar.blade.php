@props([
    'name' => null,
    'initials' => null,
    'size' => 'md',
])

@php
    $resolvedInitials = $initials;

    if (! $resolvedInitials && $name) {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $resolvedInitials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    $resolvedInitials = $resolvedInitials ?: 'MV';

    $sizes = [
        'sm' => 'size-8 text-caption',
        'md' => 'size-10 text-label-m',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center justify-center rounded-full bg-brand-subtle text-brand shrink-0 select-none {$sizeClass}",
]) }}>
    {{ $resolvedInitials }}
</span>
