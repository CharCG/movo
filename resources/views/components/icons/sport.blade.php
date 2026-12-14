@props([
    'icon' => null,
])

@php
    $value = trim((string) $icon);

    $resolvedClass = match (true) {
        str_contains($value, ' ') => $value,
        str_starts_with($value, 'fa-') => "fa-solid {$value}",
        default => match (strtolower($value)) {
            'futsal', 'mini-soccer', 'soccer', 'football', 'futbol' => 'fa-solid fa-futbol',
            'badminton' => 'fa-solid fa-feather-pointed',
            'basket', 'basketball' => 'fa-solid fa-basketball',
            'padel', 'tennis' => 'fa-solid fa-table-tennis-paddle-ball',
            'volleyball', 'voli' => 'fa-solid fa-volleyball',
            default => 'fa-solid fa-trophy',
        },
    };
@endphp

<i {{ $attributes->merge(['class' => "{$resolvedClass} inline-flex items-center justify-center shrink-0"]) }} aria-hidden="true"></i>
