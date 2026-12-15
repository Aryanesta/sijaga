<x-angsmart-layout pageTitle="Daftar Pasien">
    <div
        x-data="angsmartPatientTable(@js($patients), @js([
            'serverListUrl' => $patientListDataUrl,
            'listMeta' => $patientListMeta,
        ]))"
        class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] gap-4 animate-element animate-delay-100"
    >
        @include('apps.angsmart.partials.patient-filters', [
            'statusOptions' => $statusOptions,
        ])

        @include('apps.angsmart.partials.patient-table')
    </div>
</x-angsmart-layout>
