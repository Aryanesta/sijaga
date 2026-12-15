@props([
    'percent',
    'completed',
    'total',
    'centerLabel' => 'Pasien asuhan selesai',
])

@php
    $radius = 42;
    $circumference = 2 * M_PI * $radius;
    $completedLength = $circumference * ((int) $percent / 100);
    $remainingLength = max(0, $circumference - $completedLength);
    $gradientId = 'angsmart-donut-grad-'.uniqid();
@endphp

<div
    {{ $attributes->class(['flex flex-col items-center justify-center']) }}
    x-data="{ hoverSegment: null }"
    role="img"
    aria-label="{{ $centerLabel }} {{ $percent }} persen, {{ $completed }} dari {{ $total }} pasien aktif"
>
    <div
        class="relative h-44 w-44 transition-transform duration-200 ease-out"
        :class="hoverSegment ? 'scale-[1.03]' : 'scale-100'"
    >
        <svg
            viewBox="0 0 100 100"
            class="h-full w-full -rotate-90"
            aria-hidden="true"
        >
            <defs>
                <linearGradient id="{{ $gradientId }}" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#81D4FA" />
                    <stop offset="55%" stop-color="#29B6F6" />
                    <stop offset="100%" stop-color="#0288D1" />
                </linearGradient>
            </defs>
            <circle
                cx="50"
                cy="50"
                r="{{ $radius }}"
                fill="none"
                stroke="#E8ECF0"
                stroke-width="11"
                class="transition-opacity duration-200"
                :class="hoverSegment === 'completed' ? 'opacity-50' : 'opacity-100'"
                @mouseenter="hoverSegment = 'remaining'"
                @mouseleave="hoverSegment = null"
            />
            <circle
                cx="50"
                cy="50"
                r="{{ $radius }}"
                fill="none"
                stroke="url(#{{ $gradientId }})"
                stroke-width="11"
                stroke-linecap="round"
                stroke-dasharray="{{ $completedLength }} {{ $remainingLength }}"
                class="transition-all duration-200"
                :class="hoverSegment === 'remaining' ? 'opacity-70' : 'opacity-100'"
                @mouseenter="hoverSegment = 'completed'"
                @mouseleave="hoverSegment = null"
            />
        </svg>
        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center px-4">
            <span class="text-2xl font-bold tabular-nums text-angsmart-brand-dark leading-tight">{{ $completed }}/{{ $total }}</span>
            <span class="mt-0.5 text-xs font-semibold text-rs-text-secondary">{{ $percent }}% selesai</span>
            <span class="mt-1 text-[11px] text-rs-text-secondary leading-snug">{{ $centerLabel }}</span>
        </div>
    </div>
</div>
