@props([
    'booking',
])

@php
    use App\Enums\BookingStatus;

    $locale = app()->getLocale();
    $payment = $booking->latestPayment;
    $paidDateLabel = $payment?->paid_at
        ? $payment->paid_at->copy()->locale($locale)->isoFormat('D MMM, HH:mm')
        : null;

    $isPaid = $booking->status === BookingStatus::Paid;
    $isPending = $booking->status === BookingStatus::Pending;
    $isCancelled = $booking->status === BookingStatus::Cancelled;
    $isExpired = $booking->status === BookingStatus::Expired;

    $steps = [
        [
            'label' => __('customer.detail.step_booked'),
            'time' => $booking->created_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
            'state' => 'done',
            'icon' => 'check',
        ],
        [
            'label' => __('customer.detail.step_payment'),
            'time' => $isPaid
                ? ($paidDateLabel ?? $payment?->created_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'))
                : ($isPending ? __('customer.detail.step_awaiting') : $payment?->created_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm')),
            'state' => match (true) {
                $isPaid => 'done',
                $isPending => 'active',
                $isCancelled => 'danger',
                default => 'muted',
            },
            'icon' => match (true) {
                $isPaid => 'check',
                $isPending => 'wallet',
                $isCancelled => 'x',
                default => 'hourglass-half',
            },
        ],
        [
            'label' => match (true) {
                $isPaid => __('customer.detail.step_confirmed'),
                $isCancelled => __('customer.detail.step_cancelled'),
                $isExpired => __('customer.detail.step_expired'),
                default => __('customer.detail.step_confirmed'),
            },
            'time' => match (true) {
                $isPaid => $paidDateLabel ?? $booking->updated_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
                $isCancelled => $booking->updated_at?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
                $isExpired => ($booking->expires_at ?? $booking->updated_at)?->copy()->locale($locale)->isoFormat('D MMM, HH:mm'),
                default => null,
            },
            'state' => match (true) {
                $isPaid => 'success',
                $isCancelled => 'danger',
                $isExpired => 'muted',
                default => 'upcoming',
            },
            'icon' => match (true) {
                $isPaid => 'check',
                $isCancelled => 'x',
                $isExpired => 'circle-exclamation',
                default => 'circle-check',
            },
        ],
    ];

    $connector1Class = ($isPaid || $payment !== null) ? 'bg-accent' : 'bg-border';
    $connector2Class = match (true) {
        $isPaid => 'bg-accent',
        $isCancelled => 'bg-danger/40',
        default => 'bg-border',
    };
@endphp

<section {{ $attributes->merge(['class' => 'border border-border bg-canvas p-6 sm:p-8']) }}>
    <div class="grid grid-cols-3 items-start">
        @foreach ($steps as $index => $step)
            @php
                $nodeClass = match ($step['state']) {
                    'done' => 'bg-accent text-canvas border-accent',
                    'success' => 'bg-success-surface text-success border-success',
                    'active' => 'bg-surface text-accent border-accent',
                    'danger' => 'bg-danger-surface text-danger border-danger',
                    'muted' => 'bg-surface text-muted border-border',
                    default => 'bg-canvas text-subtle border-border',
                };
            @endphp

            <div class="relative flex flex-col items-center text-center min-w-0 px-2">
                @if ($index === 1)
                    <div aria-hidden="true" class="absolute top-5 left-0 right-1/2 h-px {{ $connector1Class }}"></div>
                @elseif ($index === 2)
                    <div aria-hidden="true" class="absolute top-5 left-0 right-1/2 h-px {{ $connector2Class }}"></div>
                @endif

                @if ($index === 0)
                    <div aria-hidden="true" class="absolute top-5 left-1/2 right-0 h-px {{ $connector1Class }}"></div>
                @elseif ($index === 1)
                    <div aria-hidden="true" class="absolute top-5 left-1/2 right-0 h-px {{ $connector2Class }}"></div>
                @endif

                <div class="relative z-10 size-10 border flex items-center justify-center shrink-0 transition-colors duration-150 {{ $nodeClass }}">
                    <x-dynamic-component :component="'icons.'.$step['icon']" class="w-4 h-4" />
                </div>
                <p class="mt-3 text-label {{ $step['state'] === 'upcoming' ? 'text-muted' : 'text-ink' }}">
                    {{ $step['label'] }}
                </p>
                @if ($step['time'])
                    <p class="mt-1 text-caption text-muted truncate max-w-full tabular-nums">
                        {{ $step['time'] }}
                    </p>
                @endif
            </div>
        @endforeach
    </div>
</section>
