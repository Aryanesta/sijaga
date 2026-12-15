@props([
    'title',
    'description',
    'complete' => false,
    'locked' => false,
    'lockMessage' => 'Selesaikan langkah sebelumnya terlebih dahulu.',
    'href' => null,
    'step' => null,
    'compact' => false,
])

@php
    $statusLabel = $complete ? 'Selesai' : ($locked ? 'Terkunci' : 'Belum selesai');
    $statusTone = $complete ? 'success' : ($locked ? 'warning' : 'info');
    $isLink = ! $locked && $href !== null;
    $cardClass = $compact
        ? 'surgicare-patient-card p-4 transition-all hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40 focus-visible:ring-offset-2'
        : 'surgicare-patient-card p-5 transition-all hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40 focus-visible:ring-offset-2';
@endphp

@if ($isLink)
    <a href="{{ $href }}" {{ $attributes->class(['group relative flex h-full flex-col', $cardClass, 'hover:border-surgicare-brand-light/60' => $compact]) }}>
        @if ($compact)
            <div class="flex items-start justify-between gap-2">
                <span class="text-3xl font-bold tabular-nums leading-none text-surgicare-brand-mid">{{ $step }}</span>
                <x-surgicare.status-badge :label="$statusLabel" :tone="$statusTone" class="shrink-0" />
            </div>
            <h3 class="mt-3 text-base font-semibold text-rs-text-primary">{{ $title }}</h3>
            <p class="mt-1 line-clamp-3 flex-1 text-sm text-rs-text-primary/80">{{ $description }}</p>
            <span class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-surgicare-brand-mid group-hover:text-surgicare-brand-dark">
                Buka
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </span>
        @else
            <div class="flex items-start justify-between gap-2">
                @if ($step !== null)
                    <span class="text-xs font-bold text-rs-text-secondary">Langkah {{ $step }}</span>
                @endif
                <x-surgicare.status-badge :label="$statusLabel" :tone="$statusTone" class="ml-auto shrink-0" />
            </div>
            <h3 class="mt-3 font-bold text-surgicare-brand-dark">{{ $title }}</h3>
            <p class="mt-2 flex-1 surgicare-patient-edu-copy">{{ $description }}</p>
            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-surgicare-brand-mid group-hover:text-surgicare-brand-dark">
                Buka
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </span>
        @endif
    </a>
@else
    <div {{ $attributes->class(['relative flex h-full flex-col opacity-90', $cardClass]) }}>
        @if ($compact)
            <div class="flex items-start justify-between gap-2">
                <span class="text-3xl font-bold tabular-nums leading-none text-surgicare-brand-mid/70">{{ $step }}</span>
                <x-surgicare.status-badge :label="$statusLabel" :tone="$statusTone" class="shrink-0" />
            </div>
            <h3 class="mt-3 text-base font-semibold text-rs-text-primary">{{ $title }}</h3>
            <p class="mt-1 line-clamp-3 flex-1 text-sm text-rs-text-primary/80">{{ $description }}</p>
        @else
            <div class="flex items-start justify-between gap-2">
                @if ($step !== null)
                    <span class="text-xs font-bold text-rs-text-secondary">Langkah {{ $step }}</span>
                @endif
                <x-surgicare.status-badge :label="$statusLabel" :tone="$statusTone" class="ml-auto shrink-0" />
            </div>
            <h3 class="mt-3 font-bold text-surgicare-brand-dark">{{ $title }}</h3>
            <p class="mt-2 flex-1 surgicare-patient-edu-copy">{{ $description }}</p>
        @endif
        @if ($locked)
            <p class="mt-3 text-sm font-medium text-rs-warning">{{ $lockMessage }}</p>
        @endif
    </div>
@endif
