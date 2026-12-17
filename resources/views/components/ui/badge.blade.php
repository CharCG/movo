@props([
    'tone' => 'neutral',
    'status' => null,
    'size' => 'sm',
])

@php
    use App\Enums\BookingStatus;

    $statusValue = $status instanceof BookingStatus ? $status->value : (is_string($status) ? strtolower($status) : null);

    $resolvedTone = match ($statusValue) {
        'paid', 'confirmed', 'active', 'visible' => 'success',
        'pending', 'awaiting_payment' => 'warning',
        'cancelled', 'rejected' => 'danger',
        'expired', 'completed', 'inactive', 'hidden' => 'neutral',
        default => $tone,
    };

    $tones = [
        'success' => 'bg-success-surface text-success border border-success/25',
        'warning' => 'bg-warning-surface text-warning border border-warning/25',
        'brand' => 'bg-surface text-accent border border-accent/25',
        'danger' => 'bg-danger-surface text-danger border border-danger/25',
        'neutral' => 'bg-surface text-muted border border-border',
    ];

    $sizes = [
        'sm' => 'h-6 px-2.5 text-caption',
        'md' => 'h-7 px-3 text-caption',
    ];

    $defaultLabel = null;
    if ($statusValue !== null) {
        $navKey = "nav.status.{$statusValue}";
        $translated = __($navKey);
        $defaultLabel = $translated !== $navKey ? $translated : ucfirst(str_replace('_', ' ', $statusValue));
    }

    $toneClass = $tones[$resolvedTone] ?? $tones['neutral'];
    $sizeClass = $sizes[$size] ?? $sizes['sm'];
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center justify-center gap-1.5 whitespace-nowrap {$sizeClass} {$toneClass}",
]) }}>
    {{ $slot->isNotEmpty() ? $slot : $defaultLabel }}
</span>
