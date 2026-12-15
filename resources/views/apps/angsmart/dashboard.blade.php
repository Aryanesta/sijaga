<x-angsmart-layout pageTitle="Dashboard">
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 animate-element animate-delay-100">
        <x-angsmart.stat-card label="Total Pasien" :value="$stats['total']" tone="primary" iconVariant="patients" stagger="animate-delay-100" />
        <x-angsmart.stat-card label="Menunggu Tindakan" :value="$stats['menunggu_tindakan']" tone="emergency" iconVariant="pending" stagger="animate-delay-200" />
        <x-angsmart.stat-card label="Dalam Asuhan" :value="$stats['dalam_asuhan']" tone="warning" iconVariant="nursing-care" stagger="animate-delay-300" />
        <x-angsmart.stat-card label="Tindakan Selesai" :value="$stats['tindakan_selesai']" tone="success" iconVariant="nursing-care" stagger="animate-delay-400" />
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <x-angsmart.glass-panel title="Status Asuhan Keperawatan" class="xl:col-span-2 animate-element animate-delay-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <x-angsmart.care-status-pie
                    :segments="$careStatus['segments']"
                    :total="$careStatus['total']"
                />
                <x-angsmart.care-status-breakdown
                    :segments="$careStatus['segments']"
                    :total="$careStatus['total']"
                />
            </div>
        </x-angsmart.glass-panel>

        <div class="hidden xl:flex xl:col-span-1 flex-col h-full min-h-0 xl:sticky xl:top-24 self-stretch">
            <x-angsmart.dashboard-aside class="h-full min-h-0" :menunggu-patients="$menungguSidebarPatients" />
        </div>
        </div>

        <div class="xl:hidden">
            <x-angsmart.dashboard-aside :menunggu-patients="$menungguSidebarPatients" />
        </div>



        <div class="animate-element animate-delay-400 w-full">
            <div
                x-data="angsmartPatientTable(@js($patients))"
                class="flex flex-col min-h-0"
            >
                @include('apps.angsmart.partials.patient-table')
            </div>
        </div>
    </div>
</x-angsmart-layout>
