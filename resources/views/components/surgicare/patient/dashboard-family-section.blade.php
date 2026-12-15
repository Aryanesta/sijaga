@props([
    'familyReadiness',
])

<div class="mx-auto w-full max-w-2xl surgicare-patient-card p-5 shadow-sm">
    <x-surgicare.patient.readiness-segmented-progress
        :progress="$familyReadiness['progress']"
        cta-key="family_cta"
    />
</div>
