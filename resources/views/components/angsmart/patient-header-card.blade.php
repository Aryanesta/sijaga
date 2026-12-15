@props([
    'patient',
])

<x-angsmart.glass-panel {{ $attributes }}>
    <div class="flex items-start gap-3 sm:gap-4">
        <span class="flex h-14 w-14 sm:h-16 sm:w-16 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-angsmart-stat-primary-from to-angsmart-stat-accent-to text-angsmart-brand-dark">
            <svg class="h-7 w-7 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </span>
        <div class="min-w-0 flex-1">
            <h2 class="text-lg sm:text-xl font-bold text-rs-text-primary break-words">{{ $patient['name'] }}</h2>
            <div class="mt-2 flex flex-wrap gap-2">
                <span class="inline-flex items-center rounded-full border border-angsmart-brand/30 bg-angsmart-brand-light/30 px-3 py-1 text-xs font-semibold text-angsmart-brand-dark">
                    No. RM {{ $patient['medical_record'] }}
                </span>
                @if (filled($patient['room'] ?? null) && ($patient['room'] ?? '') !== '—')
                    <span class="inline-flex items-center rounded-full border border-rs-border bg-white/80 px-3 py-1 text-xs font-semibold text-rs-text-primary">
                        Kamar {{ $patient['room'] }}
                    </span>
                @endif
                @if (filled($patient['bed'] ?? null) && ($patient['bed'] ?? '') !== '—')
                    <span class="inline-flex items-center rounded-full border border-rs-border bg-white/80 px-3 py-1 text-xs font-semibold text-rs-text-primary">
                        Bed {{ $patient['bed'] }}
                    </span>
                @endif
                <span class="inline-flex items-center rounded-full border border-rs-border bg-white/80 px-3 py-1 text-xs font-semibold text-rs-text-primary">
                    Usia {{ $patient['age'] }} th
                </span>
            </div>
            <p class="mt-2 text-sm break-words">
                <span class="text-rs-text-secondary">Diagnosa:</span>
                <span class="font-medium text-rs-text-primary">{{ $patient['diagnosis'] }}</span>
            </p>
        </div>
    </div>
</x-angsmart.glass-panel>
