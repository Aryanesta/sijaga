@props([
    'segments',
    'total',
])

@php
    $radius = 42;
    $circumference = 2 * M_PI * $radius;
    $strokeWidth = 11;
    $strokeColors = [
        'emergency' => '#DC2626',
        'warning' => '#D97706',
        'success' => '#059669',
    ];
    $offset = 0;
    $ariaParts = [];
@endphp

<div
    {{ $attributes->class(['flex flex-col items-center justify-center']) }}
    role="img"
    aria-label="Distribusi status asuhan {{ $total }} pasien aktif"
>
    <div class="relative h-44 w-44">
        <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90" aria-hidden="true">
            @if ((int) $total === 0)
                <circle
                    cx="50"
                    cy="50"
                    r="{{ $radius }}"
                    fill="none"
                    stroke="#E8ECF0"
                    stroke-width="{{ $strokeWidth }}"
                />
            @else
                @foreach ($segments as $segment)
                    @php
                        $length = $circumference * ((int) $segment['count'] / (int) $total);
                        $gap = max(0, $circumference - $length);
                        $color = $strokeColors[$segment['tone']] ?? '#94A3B8';
                        $ariaParts[] = $segment['label'].' '.$segment['percent'].' persen';
                    @endphp
                    @if ($length > 0)
                        <circle
                            cx="50"
                            cy="50"
                            r="{{ $radius }}"
                            fill="none"
                            stroke="{{ $color }}"
                            stroke-width="{{ $strokeWidth }}"
                            stroke-linecap="butt"
                            stroke-dasharray="{{ $length }} {{ $gap }}"
                            stroke-dashoffset="{{ -$offset }}"
                        />
                        @php
                            $offset += $length;
                        @endphp
                    @endif
                @endforeach
            @endif
        </svg>
        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center px-4">
            <span class="text-2xl font-bold tabular-nums text-angsmart-brand-dark leading-tight">{{ $total }}</span>
            <span class="mt-0.5 text-xs font-semibold text-rs-text-secondary">pasien aktif</span>
        </div>
    </div>
    @if ($ariaParts !== [])
        <p class="sr-only">{{ implode(', ', $ariaParts) }}</p>
    @endif
</div>
