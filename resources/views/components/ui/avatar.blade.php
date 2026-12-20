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
        'sm' => 'size-7 text-caption',
        'md' => 'size-9 text-label',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center justify-center bg-surface border border-border text-ink font-semibold shrink-0 select-none {$sizeClass}",
]) }}>
    {{ $resolvedInitials }}
</span>
