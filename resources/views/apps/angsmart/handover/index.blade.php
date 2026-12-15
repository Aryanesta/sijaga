<x-angsmart-layout pageTitle="Laporan Keperawatan">
    @php
        $tabs = [
            'handover' => [
                'label' => 'Handover Antar Shift',
                'href' => route('apps.angsmart.handover.index', ['tab' => 'handover', 'patient' => request()->query('patient')]),
            ],
            'history' => [
                'label' => 'Riwayat Handover',
                'href' => route('apps.angsmart.handover.index', ['tab' => 'history']),
            ],
        ];
    @endphp

    <div
        x-data="angsmartLaporanKeperawatan(@js($handoverDetails), @js($defaultPatientSlug), @js($defaultCurrentNurse), @js($handoverLastBySlug), @js($handoverHistoryForJs), @js($registeredNurses))"
        @angsmart-nursing-care-select="selectPatient($event.detail)"
        @angsmart-nursing-care-clear.window="clearPatient()"
    >
        <x-angsmart.tabs :tabs="$tabs" :active="$activeTab" />

        @if ($activeTab === 'history')
            <div class="md:hidden space-y-3">
                @forelse ($handoverHistory as $index => $entry)
                    <div class="angsmart-glass-card angsmart-surface rounded-xl p-4 shadow-sm space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-rs-text-primary">{{ $entry['patient_name'] }}</p>
                                <p class="mt-1 text-xs text-rs-text-secondary">{{ $entry['shift'] }} · {{ $entry['locked_at'] }}</p>
                            </div>
                            <x-angsmart.status-badge :label="$entry['status_label']" tone="success" />
                        </div>
                        <p class="text-sm text-rs-text-secondary">
                            <span class="font-medium text-rs-text-primary">{{ $entry['previous_nurse'] }}</span>
                            <span aria-hidden="true"> → </span>
                            <span class="font-medium text-rs-text-primary">{{ $entry['incoming_nurse'] }}</span>
                        </p>
                        <p class="text-sm text-rs-text-secondary line-clamp-2" title="{{ $entry['report_full'] }}">
                            {{ $entry['report_excerpt'] }}
                        </p>
                        <div class="flex justify-end">
                            <button
                                type="button"
                                class="angsmart-table-action-btn"
                                title="Detail handover"
                                aria-label="Detail handover"
                                @click="openHistoryDetail(historyRows[{{ $index }}])"
                            >
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <x-angsmart.glass-panel class="py-10 text-center">
                        <p class="text-sm text-rs-text-secondary">Belum ada riwayat handover.</p>
                    </x-angsmart.glass-panel>
                @endforelse
            </div>

            <div class="hidden md:block">
                <x-angsmart.table-shell class="registry-readable-table" :min-width="960">
                    <x-slot:colgroup>
                        <colgroup>
                            <col style="width: 14%" />
                            <col style="width: 8%" />
                            <col style="width: 16%" />
                            <col style="width: 28%" />
                            <col style="width: 12%" />
                            <col style="width: 10%" />
                            <col style="width: 4rem" />
                        </colgroup>
                    </x-slot:colgroup>
                    <x-slot:head>
                        <tr>
                            <th class="angsmart-table-th font-semibold">Pasien</th>
                            <th class="angsmart-table-th font-semibold">Shift</th>
                            <th class="angsmart-table-th font-semibold">Perawat</th>
                            <th class="angsmart-table-th angsmart-table-cell-wrap font-semibold">Isi laporan</th>
                            <th class="angsmart-table-th font-semibold">Dikunci</th>
                            <th class="angsmart-table-th font-semibold">Status</th>
                            <th class="angsmart-table-th angsmart-table-cell-fit font-semibold text-right">Aksi</th>
                        </tr>
                    </x-slot:head>
                    <x-slot:body>
                        <tbody>
                            @forelse ($handoverHistory as $index => $entry)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="angsmart-table-td font-medium text-rs-text-primary">{{ $entry['patient_name'] }}</td>
                                    <td class="angsmart-table-td">{{ $entry['shift'] }}</td>
                                    <td class="angsmart-table-td angsmart-table-cell-wrap">
                                        <span class="block">{{ $entry['previous_nurse'] }}</span>
                                        <span class="text-xs text-rs-text-secondary">→ {{ $entry['incoming_nurse'] }}</span>
                                    </td>
                                    <td class="angsmart-table-td angsmart-table-cell-wrap text-rs-text-secondary" title="{{ $entry['report_full'] }}">
                                        {{ $entry['report_excerpt'] }}
                                    </td>
                                    <td class="angsmart-table-td">{{ $entry['locked_at'] }}</td>
                                    <td class="angsmart-table-td">
                                        <x-angsmart.status-badge :label="$entry['status_label']" tone="success" />
                                    </td>
                                    <td class="angsmart-table-td angsmart-table-cell-fit text-right">
                                        <button
                                            type="button"
                                            class="angsmart-table-action-btn"
                                            title="Detail handover"
                                            aria-label="Detail handover"
                                            @click="openHistoryDetail(historyRows[{{ $index }}])"
                                        >
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="angsmart-table-td angsmart-table-cell-wrap py-12 text-center text-sm text-rs-text-secondary">
                                        Belum ada riwayat handover.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-slot:body>
                </x-angsmart.table-shell>
            </div>
        @else
            <x-angsmart.patient-search-select :patients="$patients" :selected-slug="$defaultPatientSlug" />

            <x-angsmart.glass-panel
                x-show="!selectedSlug"
                x-cloak
                class="py-10 text-center"
            >
                <p class="text-base font-semibold text-rs-text-primary">Belum ada pasien dipilih</p>
                <p class="mt-2 text-sm text-rs-text-secondary max-w-md mx-auto">
                    Gunakan kolom <span class="font-semibold">Pilih pasien</span> di atas untuk melihat informasi dan handover.
                </p>
            </x-angsmart.glass-panel>

            <x-angsmart.glass-panel x-show="selectedSlug" x-cloak>
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 items-start">
                    <div class="space-y-6">
                        <div>
                            <h3 class="font-semibold text-rs-text-primary mb-3">Informasi Pasien</h3>
                            @include('apps.angsmart.partials.handover-patient-info')
                        </div>

                        <div>
                            <h3 class="font-semibold text-rs-text-primary mb-3">Rangkuman Asuhan</h3>
                            <ul class="space-y-2 text-sm">
                                <template x-for="(line, index) in detail.summary" :key="index">
                                    <li class="flex items-start gap-2">
                                        <span class="text-rs-success mt-0.5" aria-hidden="true">✓</span>
                                        <span x-text="line"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-end">
                            <button
                                type="button"
                                @click="openDrawer()"
                                class="angsmart-btn-primary inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold !w-auto shrink-0"
                            >
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Tambah laporan
                            </button>
                        </div>

                        <div class="rounded-xl border border-rs-border/80 bg-white/50 px-4 py-4 text-sm space-y-2">
                        <h3 class="font-semibold text-rs-text-primary">Handover terakhir</h3>
                        <template x-if="lastHandoverMessage">
                            <div>
                                <p class="text-xs text-rs-text-secondary mb-1" x-text="lastHandoverMessage.locked_at"></p>
                                <p class="text-xs text-rs-text-secondary mb-2">
                                    <span x-text="lastHandoverMessage.previous_nurse"></span>
                                    <span aria-hidden="true"> → </span>
                                    <span x-text="lastHandoverMessage.incoming_nurse"></span>
                                </p>
                                <p class="text-rs-text-secondary whitespace-pre-line" x-text="lastHandoverMessage.message"></p>
                            </div>
                        </template>
                        <template x-if="!lastHandoverMessage">
                            <p class="text-rs-text-secondary">Belum ada handover untuk pasien ini.</p>
                        </template>
                        </div>
                    </div>
                </div>
            </x-angsmart.glass-panel>
        @endif

        @include('apps.angsmart.partials.laporan-keperawatan-drawer', ['patients' => $patients])
        @include('apps.angsmart.partials.laporan-keperawatan-history-modal')
    </div>
</x-angsmart-layout>
