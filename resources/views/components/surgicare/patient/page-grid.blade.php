@props([
    'title' => null,
    'showRail' => true,
    'showJourneyProgressNav' => false,
    'showBackToHome' => true,
    'matchDashboardWidth' => false,
])

<div class="space-y-6">
    @if ($showRail && ($surgicarePortalPatient ?? null) !== null)
        <div class="lg:hidden">
            <x-surgicare.patient.patient-context-card :patient="$surgicarePortalPatient" />
        </div>
    @endif

    <div class="lg:grid lg:grid-cols-12 lg:items-start lg:gap-6">
        @if ($showRail)
            <div class="hidden lg:col-span-3 lg:block">
                <x-surgicare.patient.profile-rail variant="minimal" />
            </div>
        @endif

        <div @class([
            'min-w-0 space-y-6',
            'lg:col-span-9' => $showRail,
            'lg:col-span-12' => ! $showRail,
            'mx-auto w-full max-w-2xl' => $matchDashboardWidth,
        ])>
            @if ($title)
                <header class="flex items-center gap-2 sm:gap-3">
                    @if ($showBackToHome)
                        <a
                            href="{{ route('apps.surgicare.patient.index') }}"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-surgicare-brand-dark transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40"
                            aria-label="Kembali ke beranda"
                        >
                            <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                            </svg>
                        </a>
                    @endif
                    <h1 class="min-w-0 text-2xl font-bold text-surgicare-brand-dark">{{ $title }}</h1>
                </header>
            @endif

            @if ($showJourneyProgressNav && ($surgicareShowJourneyProgressNav ?? false))
                <div class="surgicare-journey-progress-nav-section">
                    <x-surgicare.patient.journey-progress-nav
                        :segments="$surgicareJourneyProgressSegments ?? []"
                        :current-step-key="$surgicareJourneyCurrentStepKey"
                    />
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>
