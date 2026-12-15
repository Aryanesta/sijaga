@props([
    'active' => 'video',
])

<nav
    class="ansafe-patient-card p-2"
    aria-label="Menu portal pasien ANSafe"
>
    <ul class="flex flex-col gap-1 sm:flex-row sm:gap-2">
        <li class="flex-1">
            <a
                href="{{ route('apps.ansafe.patient.index') }}"
                @class([
                    'flex min-h-11 items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-ansafe-brand-mid/40',
                    'bg-ansafe-brand text-white' => $active === 'video',
                    'text-rs-text-secondary hover:bg-amber-50/80 hover:text-rs-text-primary' => $active !== 'video',
                ])
                @if ($active === 'video') aria-current="page" @endif
            >
                Video edukasi
            </a>
        </li>
        <li class="flex-1">
            <a
                href="{{ route('apps.ansafe.patient.family-monitoring') }}"
                @class([
                    'flex min-h-11 items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-ansafe-brand-mid/40',
                    'bg-ansafe-brand text-white' => $active === 'family-monitoring',
                    'text-rs-text-secondary hover:bg-amber-50/80 hover:text-rs-text-primary' => $active !== 'family-monitoring',
                ])
                @if ($active === 'family-monitoring') aria-current="page" @endif
            >
                Monitoring keluarga
            </a>
        </li>
    </ul>
</nav>
