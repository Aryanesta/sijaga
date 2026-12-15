@props([
    'segments',
    'total',
])

@php
    $toneStyles = [
        'emergency' => ['pill' => 'bg-rs-emergency', 'border' => 'border-rs-emergency/25', 'bg' => 'bg-rs-emergency/5'],
        'warning' => ['pill' => 'bg-rs-warning', 'border' => 'border-rs-warning/30', 'bg' => 'bg-rs-warning/10'],
        'success' => ['pill' => 'bg-rs-success', 'border' => 'border-rs-success/30', 'bg' => 'bg-rs-success/10'],
    ];
@endphp

<div {{ $attributes->class(['grid gap-3']) }}>
    @foreach ($segments as $segment)
        @php
            $style = $toneStyles[$segment['tone']] ?? $toneStyles['warning'];
        @endphp
        <div @class([
            'rounded-xl border px-4 py-3 shadow-sm transition-shadow hover:shadow-md',
            $style['border'],
            $style['bg'],
        ])>
            <div class="flex items-start gap-3">
                <span @class(['mt-1 h-2 w-8 shrink-0 rounded-full', $style['pill']]) aria-hidden="true"></span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-rs-text-primary leading-snug">{{ $segment['label'] }}</p>
                    <div class="mt-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <span class="text-base font-bold tabular-nums text-rs-text-primary">{{ $segment['count'] }} pasien</span>
                        <span class="text-sm font-semibold tabular-nums text-angsmart-brand-dark">{{ $segment['percent'] }}%</span>
                        @if ((int) $total > 0)
                            <span class="text-xs text-rs-text-secondary">dari {{ $total }} pasien aktif</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
