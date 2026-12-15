<x-ansafe-layout pageTitle="Dashboard">
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <x-ansafe.stat-card
                label="Total Pasien"
                :value="$stats['total']"
                tone="primary"
                iconVariant="patients"
                stagger="animate-delay-100"
            />
            <x-ansafe.stat-card
                label="Edukasi Belum Diakses"
                :value="$stats['education_pending']"
                tone="accent"
                iconVariant="education"
                stagger="animate-delay-200"
            />
            <x-ansafe.stat-card
                label="Checklist Keluarga Selesai"
                :value="$stats['family_checklist_complete']"
                tone="success"
                iconVariant="checklist"
                stagger="animate-delay-300"
            />
            <x-ansafe.stat-card
                label="Video Edukasi Terpublish"
                :value="$stats['published_video_count']"
                tone="primary"
                iconVariant="education"
                stagger="animate-delay-400"
            />
        </div>

        <div class="animate-element animate-delay-400 w-full">
            @include('apps.ansafe.partials.patient-table', [
                'patients' => $patients,
                'showFilters' => false,
                'patientListDataUrl' => $patientListDataUrl,
                'patientListMeta' => $patientListMeta,
                'roomOptions' => $roomOptions,
            ])
        </div>
    </div>
</x-ansafe-layout>
