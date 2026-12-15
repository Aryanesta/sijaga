@props([
    'patient' => null,
    'nextStep' => null,
    'variant' => 'dashboard',
])

@php
    $patient = $patient ?? ($surgicarePortalPatient ?? null);
    $summary = $surgicarePortalSummary ?? [];
    $portalMeta = $surgicarePortalMeta ?? null;

    if ($variant === 'dashboard' && $nextStep === null && $portalMeta !== null) {
        $nextStep = $portalMeta->nextStepRecommendation($summary);
    }
@endphp

@if ($patient !== null)
    <aside {{ $attributes->class(['space-y-4']) }}>
        @if ($variant !== 'dashboard')
            <x-surgicare.patient.patient-context-card :patient="$patient" />
        @endif
    </aside>
@endif
