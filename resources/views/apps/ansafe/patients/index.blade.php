<x-ansafe-layout pageTitle="Daftar Pasien">
    <div class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] animate-element animate-delay-100">
        @include('apps.ansafe.partials.patient-table', [
            'patients' => $patients,
            'roomOptions' => $roomOptions,
            'defaultHighRiskOnly' => false,
            'patientListDataUrl' => $patientListDataUrl,
            'patientListMeta' => $patientListMeta,
        ])
    </div>
</x-ansafe-layout>
