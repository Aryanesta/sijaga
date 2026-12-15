@props([
    'patient',
    'variant' => 'default',
])

@php
    use App\Enums\Angsmart\SurgicalPhase;

    $phase = $patient['phase'] instanceof SurgicalPhase
        ? $patient['phase']
        : ($patient['phase'] === 'pre_op' ? SurgicalPhase::PreOp : SurgicalPhase::PostOp);

    $phaseLabel = $phase === SurgicalPhase::PreOp ? 'Sebelum operasi' : 'Setelah operasi';
    $phaseTone = $phase === SurgicalPhase::PreOp ? 'phase_pre' : 'phase_post';
    $centered = $variant === 'centered';
    $room = $patient['room'] ?? '';
    $bed = $patient['bed'] ?? '';
    $showRoom = filled($room) && $room !== '—';
    $showBed = filled($bed) && $bed !== '—';
@endphp

<div {{ $attributes->class([
    'surgicare-patient-card p-5 shadow-sm',
    'mx-auto max-w-lg text-center' => $centered,
]) }}>
    @if ($centered)
        <div class="flex flex-col items-center gap-4">
            <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-white/60 bg-surgicare-brand-pale/50 text-surgicare-brand-dark">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </span>
            <div class="min-w-0 w-full">
                <h2 class="text-xl font-bold text-rs-text-primary">{{ $patient['name'] }}</h2>
                <div class="mt-2 flex justify-center">
                    <x-surgicare.status-badge :label="$phaseLabel" :tone="$phaseTone" />
                </div>
                <dl class="mt-4 space-y-2 text-sm text-rs-text-primary">
                    <div>
                        <dt class="font-semibold text-rs-text-secondary">No. rekam medis</dt>
                        <dd class="mt-0.5 text-base text-rs-text-primary">{{ $patient['medical_record'] }}</dd>
                    </div>
                    @if ($showRoom)
                        <div>
                            <dt class="font-semibold text-rs-text-secondary">Kamar</dt>
                            <dd class="mt-0.5 text-base text-rs-text-primary">{{ $room }}</dd>
                        </div>
                    @endif
                    @if ($showBed)
                        <div>
                            <dt class="font-semibold text-rs-text-secondary">Bed</dt>
                            <dd class="mt-0.5 text-base text-rs-text-primary">{{ $bed }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="font-semibold text-rs-text-secondary">Usia</dt>
                        <dd class="mt-0.5 text-base text-rs-text-primary">{{ $patient['age'] }} tahun</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-rs-text-secondary">Prosedur</dt>
                        <dd class="mt-0.5 text-base text-rs-text-primary">{{ $patient['procedure'] }}</dd>
                    </div>
                    @if (filled($patient['diagnosis'] ?? null) && ($patient['diagnosis'] ?? '') !== '—')
                        <div>
                            <dt class="font-semibold text-rs-text-secondary">Diagnosa</dt>
                            <dd class="mt-0.5 line-clamp-3 surgicare-patient-edu-copy" title="{{ $patient['diagnosis'] }}">{{ $patient['diagnosis'] }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    @else
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-white/60 bg-surgicare-brand-pale/50 text-surgicare-brand-dark">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-bold text-rs-text-primary">{{ $patient['name'] }}</h2>
                    <x-surgicare.status-badge :label="$phaseLabel" :tone="$phaseTone" />
                </div>
                <p class="mt-1 text-sm text-rs-text-primary/80">
                    No. RM {{ $patient['medical_record'] }}
                    <span class="mx-1">|</span>
                    {{ $patient['age'] }} Tahun
                </p>
                @if ($showRoom || $showBed)
                    <div class="mt-2 flex flex-wrap gap-2">
                        <x-clinical.patient-room-bed-badges :room="$room" :bed="$bed" />
                    </div>
                @endif
                <p class="mt-2 text-sm text-rs-text-primary">
                    <span class="font-semibold">Prosedur:</span> {{ $patient['procedure'] }}
                </p>
                <p class="mt-1 surgicare-patient-edu-copy">{{ $patient['diagnosis'] }}</p>
            </div>
        </div>
    @endif
</div>
