@props([
    'patient',
    /** Card beranda: gradien amber halus, putih dominan (selaras Surgicare pasien) */
    'gradientCard' => true,
])

<div {{ $attributes->class([
    'ansafe-patient-card p-5 shadow-sm',
    'ansafe-patient-identity-gradient-card' => $gradientCard,
]) }}>
    <div @class([
        'flex items-start gap-3 sm:gap-4',
        'relative z-10' => $gradientCard,
    ])>
        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-ansafe-stat-patient-from to-ansafe-brand-mid text-ansafe-brand-dark sm:h-16 sm:w-16">
            <svg class="h-7 w-7 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </span>
        <div class="min-w-0 flex-1">
            <h2 class="text-lg font-bold break-words text-rs-text-primary sm:text-xl">{{ $patient['name'] }}</h2>
            <div class="mt-2 flex flex-wrap gap-2">
                <span class="inline-flex items-center rounded-full border border-ansafe-brand-mid/30 bg-ansafe-stat-patient-from/40 px-3 py-1 text-xs font-semibold text-ansafe-brand-dark">
                    No. RM {{ $patient['medical_record'] }}
                </span>
                <x-clinical.patient-room-bed-badges
                    :room="$patient['room']"
                    :bed="$patient['bed']"
                    badge-class="border-ansafe-brand-mid/30 bg-ansafe-stat-patient-from/40 text-ansafe-brand-dark"
                />
                <span class="inline-flex items-center rounded-full border border-rs-border bg-white/80 px-3 py-1 text-xs font-semibold text-rs-text-primary">
                    Usia {{ $patient['age'] }} th
                </span>
            </div>
            @if (filled($patient['diagnosis'] ?? null) && ($patient['diagnosis'] ?? '') !== '—')
                <p class="mt-2 break-words text-sm">
                    <span class="text-rs-text-secondary">Diagnosa:</span>
                    <span class="font-medium text-rs-text-primary">{{ $patient['diagnosis'] }}</span>
                </p>
            @endif
        </div>
    </div>
</div>
