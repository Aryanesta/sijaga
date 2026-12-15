<x-mdp-layout pageTitle="Daftar Pasien Aktif">
    <div
        x-data="integrationPatientCrud(
            @js($patients),
            @js($admissionHistory),
            @js($readmissionCandidates),
            @js($emptyModuleBadges),
            @js($phaseOptions),
            @js($genderOptions),
            @js($api),
            @js('active')
        )"
        x-init="init()"
        class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] gap-4 animate-element animate-delay-100"
    >
        @include('integration.patients.partials.patient-form-modal')
        @include('integration.patients.partials.discharge-patient-modal')
        @include('integration.patients.partials.readmission-modal')

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between shrink-0">
            <label class="relative flex-1 min-w-0 w-full sm:max-w-md" for="patient-search">
                <span class="sr-only">Cari pasien aktif</span>
                <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
                <input id="patient-search" type="search" x-model="search" @input="page = 1" placeholder="Cari nama, No. RM, kamar, diagnosa..." class="mdp-filter-input w-full rounded-xl py-2.5 pl-10 pr-4 text-sm focus:border-mdp-brand focus:ring-mdp-brand" />
            </label>
            <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                <button type="button" @click="openReadmission()" class="mdp-btn-outline inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-semibold">Rawat ulang</button>
                <button type="button" @click="openCreateForm()" class="mdp-btn-primary inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-semibold"><span aria-hidden="true">+</span> Tambah pasien baru</button>
            </div>
        </div>

        <p x-show="loading" x-cloak class="text-sm text-rs-text-secondary" aria-live="polite">Memuat data pasien…</p>

        <div class="flex flex-1 flex-col min-h-0 gap-3">
            @include('integration.patients.partials.patient-table')
        </div>

        @include('integration.partials.password-credential-modal')
    </div>
</x-mdp-layout>
