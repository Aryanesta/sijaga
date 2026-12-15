@props([
    'patient',
    /** `end` = top-aligned actions; `center` = vertically centered actions (monitoring back link) */
    'actionsAlign' => 'end',
    /** Card beranda: gradien hijau halus, putih dominan */
    'gradientCard' => false,
])

@php
    use App\Enums\Angsmart\SurgicalPhase;

    $phase = $patient['phase'] instanceof SurgicalPhase
        ? $patient['phase']
        : ($patient['phase'] === 'pre_op' ? SurgicalPhase::PreOp : SurgicalPhase::PostOp);

    $phaseLabel = $phase === SurgicalPhase::PreOp ? 'Sebelum operasi' : 'Setelah operasi';

    $rowItemsAlign = $actionsAlign === 'center' ? 'lg:items-center' : 'lg:items-start';
@endphp

<div {{ $attributes->class([
    'surgicare-patient-card p-5 shadow-sm',
    'surgicare-patient-identity-gradient-card' => $gradientCard,
]) }}>
    <div @class([
        'flex flex-col gap-4 lg:flex-row lg:justify-between',
        'relative z-10' => $gradientCard,
        $rowItemsAlign,
    ])>
        <div class="flex min-w-0 flex-1 items-start gap-3 sm:gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-surgicare-brand-pale to-surgicare-brand-mid text-surgicare-brand-dark sm:h-16 sm:w-16">
                <svg class="h-7 w-7 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="text-lg font-bold break-words text-rs-text-primary sm:text-xl">{{ $patient['name'] }}</h2>
                <div class="mt-2 flex flex-wrap gap-2">
                    <span class="inline-flex items-center rounded-full border border-surgicare-brand-mid/30 bg-surgicare-brand-pale/40 px-3 py-1 text-xs font-semibold text-surgicare-brand-dark">
                        No. RM {{ $patient['medical_record'] }}
                    </span>
                    <x-clinical.patient-room-bed-badges
                        :room="$patient['room'] ?? ''"
                        :bed="$patient['bed'] ?? ''"
                    />
                    <span class="inline-flex items-center rounded-full border border-surgicare-brand-mid/30 bg-surgicare-brand-pale/40 px-3 py-1 text-xs font-semibold text-surgicare-brand-dark">
                        {{ $phaseLabel }}
                    </span>
                    <span class="inline-flex items-center rounded-full border border-rs-border bg-white/80 px-3 py-1 text-xs font-semibold text-rs-text-primary">
                        Usia {{ $patient['age'] }} th
                    </span>
                </div>
                <p class="mt-2 break-words text-sm">
                    <span class="text-rs-text-secondary">Prosedur:</span>
                    <span class="font-medium text-rs-text-primary">{{ $patient['procedure'] }}</span>
                </p>
                @if (filled($patient['diagnosis'] ?? null) && ($patient['diagnosis'] ?? '') !== '—')
                    <p class="mt-1 break-words text-sm">
                        <span class="text-rs-text-secondary">Diagnosa:</span>
                        <span class="font-medium text-rs-text-primary">{{ $patient['diagnosis'] }}</span>
                    </p>
                @endif
            </div>
        </div>
        @isset($actions)
            <div class="shrink-0 w-full lg:w-auto">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
