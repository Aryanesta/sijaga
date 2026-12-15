@props([
    'patient',
    'segments' => [],
    'currentStepKey' => null,
    'backHref' => null,
    'backLabel' => 'Kembali ke Monitoring',
    'journeyNavVariant' => 'monitoring',
])

@php
    $backHref = $backHref ?? route('apps.surgicare.monitoring.index');
@endphp

<div {{ $attributes->class(['mb-6 space-y-4']) }}>
    <x-surgicare.patient.patient-identity-header :patient="$patient" actions-align="center">
        <x-slot:actions>
            <a
                href="{{ $backHref }}"
                class="inline-flex w-full items-center justify-center rounded-xl border border-surgicare-brand-mid px-4 py-2 text-sm font-semibold text-surgicare-brand-dark transition-colors hover:bg-surgicare-brand-pale/30 lg:w-auto"
            >
                {{ $backLabel }}
            </a>
        </x-slot:actions>
    </x-surgicare.patient.patient-identity-header>

    @if (count($segments) > 0)
        <div class="surgicare-journey-progress-nav-section">
            <x-surgicare.patient.journey-progress-nav
                :variant="$journeyNavVariant"
                :segments="$segments"
                :current-step-key="$currentStepKey"
            />
        </div>
    @endif
</div>
