@props([
    'readiness',
])

<div class="mx-auto w-full max-w-2xl surgicare-patient-card p-5 shadow-sm">
    <x-surgicare.patient.operative-readiness :readiness="$readiness" embedded />
</div>
