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
        'success' => 'bg-success-subtle text-success',
        'warning' => 'bg-warning-subtle text-warning',
        'brand' => 'bg-brand-subtle text-brand',
        'danger' => 'bg-danger-subtle text-danger',
        'neutral' => 'bg-muted text-secondary',
    ];

    $sizes = [
        'sm' => 'h-6 px-2.5 text-caption',
        'md' => 'h-7 px-3 text-body-s-medium',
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
    'class' => "inline-flex items-center justify-center gap-1.5 rounded-full whitespace-nowrap {$sizeClass} {$toneClass}",
]) }}>
    {{ $slot->isNotEmpty() ? $slot : $defaultLabel }}
</span>
