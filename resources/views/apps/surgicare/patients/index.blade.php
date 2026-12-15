<x-surgicare-layout pageTitle="Daftar Pasien">
    <div
        x-data="surgicarePatientTable(@js($patients), @js([
            'serverListUrl' => $patientListDataUrl,
            'listMeta' => $patientListMeta,
        ]))"
        class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] gap-4"
    >
        @include('apps.surgicare.partials.patient-filters', [
            'phaseOptions' => $phaseOptions,
        ])

        @include('apps.surgicare.partials.patient-table')
    </div>
</x-surgicare-layout>
