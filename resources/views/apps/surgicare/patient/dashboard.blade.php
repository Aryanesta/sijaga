<x-surgicare-patient-layout active-nav="dashboard" page-title="Beranda">
    <div class="space-y-6">
        <x-surgicare.patient.patient-identity-header
            :patient="$patient"
            :gradient-card="true"
            class="mx-auto max-w-2xl w-full"
        />

        <div class="surgicare-patient-disclaimer mx-auto w-full max-w-2xl rounded-2xl px-4 py-3">
            <p class="mb-1 text-xs font-bold text-rs-text-primary">Penting</p>
            <p class="text-sm">{{ $content['important_notice'] }}</p>
        </div>

        <x-surgicare.patient.dashboard-journey-section :readiness="$readiness" />

        <x-surgicare.patient.dashboard-family-section :family-readiness="$familyReadiness" />
    </div>

    @if ($showWelcomeAlert && $nextStep !== null)
        <x-surgicare.patient.next-step-popout
            :next-step="$nextStep"
            :dismiss-url="route('apps.surgicare.patient.welcome.dismiss')"
        />
    @endif
</x-surgicare-patient-layout>
