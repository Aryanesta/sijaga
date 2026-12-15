<x-angsmart-layout pageTitle="Asuhan Keperawatan">
    <div
        x-data="angsmartNursingCarePage(
            @js($patients),
            @js($initialSlug),
            @js($initialPanelHtml ?? null),
            @js($panelUrlTemplate),
            @js($initialTab ?? 'input')
        )"
        @angsmart-nursing-care-select="selectPatient($event.detail)"
        @angsmart-nursing-care-clear.window="clearPatient()"
    >
        <x-angsmart.patient-search-select :patients="$patients" :selected-slug="$initialSlug" />

        <div class="relative z-0 mt-6 space-y-4">
            <div x-show="loading" x-cloak class="text-sm text-rs-text-secondary" role="status">
                Memuat data pasien...
            </div>

            <p x-show="loadError" x-cloak class="text-sm text-rs-emergency font-medium" role="alert" x-text="loadError"></p>

            <x-angsmart.glass-panel
                x-show="!selectedSlug && !loading"
                x-cloak
                class="py-10 text-center"
            >
                <p class="text-base font-semibold text-rs-text-primary">Belum ada pasien dipilih</p>
                <p class="mt-2 text-sm text-rs-text-secondary max-w-md mx-auto">
                    Gunakan kolom <span class="font-semibold">Pilih pasien</span> di atas untuk membuka input asuhan, monitoring, riwayat, dan diagnosa keperawatan.
                </p>
            </x-angsmart.glass-panel>

            <div x-ref="patientPanel" x-show="selectedSlug" x-cloak></div>
        </div>
    </div>
</x-angsmart-layout>
