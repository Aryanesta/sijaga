<div
    x-data="surgicareDashboardIncompleteTable(@js($incompleteGuidePatients), @js([
        'dataUrl' => $incompleteGuidePatientsDataUrl,
        'listMeta' => $incompleteGuidePatientsMeta,
    ]))"
>
    <x-surgicare.table-shell class="surgicare-staff-dashboard-table" :minWidth="720">
        <x-slot:colgroup>
            <colgroup>
                <col class="surgicare-col-no" />
                <col class="surgicare-col-name" />
                <col class="surgicare-col-rm" />
                <col class="surgicare-col-room-bed" />
                <col class="surgicare-col-procedure" />
                <col class="surgicare-col-care-phase" />
                <col class="surgicare-col-status" />
            </colgroup>
        </x-slot:colgroup>
        <x-slot:head>
            <tr>
                <th colspan="7" class="surgicare-table-th !max-w-none whitespace-normal px-4 py-3 text-left font-semibold text-rs-text-primary border-b border-slate-200">
                    Pasien Belum Menyelesaikan Guide
                </th>
            </tr>
            <tr>
                <th class="surgicare-table-th surgicare-table-cell-fit px-2 text-center font-semibold">No</th>
                <th class="surgicare-table-th font-semibold">Nama Pasien</th>
                <th class="surgicare-table-th font-semibold">No. RM</th>
                <th class="surgicare-table-th font-semibold">Kamar/Bed</th>
                <th class="surgicare-table-th surgicare-dashboard-balanced-col font-semibold">Jenis Tindakan</th>
                <th class="surgicare-table-th surgicare-dashboard-balanced-col font-semibold">Status Perawatan</th>
                <th class="surgicare-table-th font-semibold">Status</th>
            </tr>
        </x-slot:head>
        <x-slot:body>
            <tbody>
                <template x-if="isEmpty() && !loading">
                    <tr>
                        <td colspan="7" class="surgicare-table-td !max-w-none whitespace-normal px-4 py-8 text-center text-rs-text-secondary">
                            Semua pasien aktif telah menyelesaikan guide edukasi.
                        </td>
                    </tr>
                </template>
                <template x-for="(row, index) in paginatedRows()" :key="row.medical_record + '-' + row.name">
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="surgicare-table-td surgicare-table-cell-fit px-2 text-center text-rs-text-secondary" x-text="rowNumber(index)"></td>
                        <td class="surgicare-table-td font-medium" x-text="row.name"></td>
                        <td class="surgicare-table-td tabular-nums" x-text="row.medical_record"></td>
                        <td class="surgicare-table-td whitespace-nowrap tabular-nums" x-text="row.room_bed"></td>
                        <td class="surgicare-table-td surgicare-dashboard-balanced-col" x-text="row.procedure"></td>
                        <td class="surgicare-table-td surgicare-dashboard-balanced-col" x-text="row.care_phase_label"></td>
                        <td class="surgicare-table-td">
                            <span
                                class="inline-flex whitespace-normal text-center rounded-full border px-2.5 py-0.5 text-xs font-semibold leading-tight"
                                :class="statusBadgeClass(row.status_tone)"
                                x-text="row.status_label"
                            ></span>
                            <template x-if="row.guide_warning">
                                <span
                                    class="ml-1 inline-flex rounded-full border px-2 py-0.5 text-xs font-semibold"
                                    :class="guideWarningClass(row.guide_warning)"
                                    x-text="guideWarningLabel(row.guide_warning)"
                                ></span>
                            </template>
                        </td>
                    </tr>
                </template>
            </tbody>
        </x-slot:body>
        <x-slot:footer>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between px-4 py-3 border-t border-slate-200 text-sm text-rs-text-secondary">
                <p x-text="paginationSummary()"></p>
                <div class="flex flex-wrap items-center justify-center gap-2 max-md:text-xs">
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 px-3 py-1 max-md:px-2 max-md:py-1 disabled:opacity-40"
                        :disabled="page === 1 || loading"
                        @click="page--"
                    >&lsaquo;</button>
                    <template x-for="p in totalPages()" :key="p">
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1 max-md:px-2 max-md:py-1 font-semibold"
                            :class="p === page ? 'bg-surgicare-brand-mid text-white' : 'border border-slate-200 text-rs-text-primary'"
                            :disabled="loading"
                            @click="page = p"
                            x-text="p"
                        ></button>
                    </template>
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 px-3 py-1 max-md:px-2 max-md:py-1 disabled:opacity-40"
                        :disabled="page === totalPages().length || loading"
                        @click="page++"
                    >&rsaquo;</button>
                </div>
            </div>
        </x-slot:footer>
    </x-surgicare.table-shell>
</div>
