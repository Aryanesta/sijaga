<x-surgicare-layout pageTitle="Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <x-surgicare.stat-card label="Total Pasien Bedah" :value="$stats['total_bedah']" tone="success" :neutral-value="true">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </x-slot:icon>
        </x-surgicare.stat-card>
        <x-surgicare.stat-card label="Dalam Keperawatan" :value="$stats['inpatient_care']" tone="primary">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </x-slot:icon>
        </x-surgicare.stat-card>
        <x-surgicare.stat-card label="Alert Aktif" :value="$stats['alert_aktif']" tone="emergency">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </x-slot:icon>
        </x-surgicare.stat-card>
        <x-surgicare.stat-card label="Sudah Baca Guide" :value="$stats['pasien_baca_guide']" tone="success">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </x-slot:icon>
        </x-surgicare.stat-card>
    </div>

    @include('apps.surgicare.partials.dashboard-incomplete-guide-table', [
        'incompleteGuidePatients' => $incompleteGuidePatients,
        'incompleteGuidePatientsMeta' => $incompleteGuidePatientsMeta,
        'incompleteGuidePatientsDataUrl' => $incompleteGuidePatientsDataUrl,
    ])
</x-surgicare-layout>
