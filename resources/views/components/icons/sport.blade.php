@props([
    'icon' => null,
])

@php
    $slug = \Illuminate\Support\Str::slug((string) ($icon ?? $name ?? 'court-sport'));
    $slug = match ($slug) {
        'futsal', 'mini-soccer', 'soccer', 'sepak-bola' => 'futbol',
        'basket' => 'basketball',
        'bulutangkis', 'bulu-tangkis' => 'badminton',
        'bowling' => 'bowling-ball',
        'padel' => 'padel-ball',
        'tennis', 'tenis' => 'tennis-ball',
        'table-tennis', 'ping-pong', 'pingpong', 'tenis-meja', 'pickleball', 'tennis-paddle' => 'table-tennis-paddle-ball',
        'volley', 'voli' => 'volleyball',
        default => $slug,
    };
    $component = \Illuminate\Support\Facades\View::exists("components.icons.{$slug}")
        ? "icons.{$slug}"
        : 'icons.court-sport';
@endphp

<x-dynamic-component :component="$component" {{ $attributes }} />
