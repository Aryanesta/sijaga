<x-mdp-layout pageTitle="Riwayat Rawat">
    <div
        x-data="integrationPatientCrud(
            @js($patients),
            @js($admissionHistory),
            @js($readmissionCandidates),
            @js($emptyModuleBadges),
            @js($phaseOptions),
            @js($genderOptions),
            @js($api),
            @js('history')
        )"
        x-init="init()"
        class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] gap-4 animate-element animate-delay-100"
    >
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between shrink-0">
            <label class="relative flex-1 min-w-0 w-full sm:max-w-md" for="history-search">
                <span class="sr-only">Cari riwayat rawat</span>
                <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
                <input id="history-search" type="search" x-model="historySearch" @input="historyPage = 1" placeholder="Cari nama, No. RM, atau diagnosa..." class="mdp-filter-input w-full rounded-xl py-2.5 pl-10 pr-4 text-sm focus:border-mdp-brand focus:ring-mdp-brand" />
            </label>
        </div>

        <p x-show="loading" x-cloak class="text-sm text-rs-text-secondary" aria-live="polite">Memuat riwayat rawat…</p>

        <div class="flex flex-1 flex-col min-h-0 gap-3">
            @include('integration.patients.partials.admission-history-table')
        </div>
    </div>
</x-mdp-layout>
