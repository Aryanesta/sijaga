<x-surgicare.table-shell class="registry-readable-table" :minWidth="1360">
    <x-slot:colgroup>
        <colgroup>
            <col class="surgicare-col-no" />
            <col class="surgicare-col-name" />
            <col class="surgicare-col-rm" />
            <col class="surgicare-col-room-bed" />
            <col class="surgicare-col-age" />
            <col class="surgicare-col-diagnosis" />
            <col class="surgicare-col-procedure" />
            <col class="surgicare-col-care-phase" />
            <col class="surgicare-col-status" />
            <col class="surgicare-col-guide" />
        </colgroup>
    </x-slot:colgroup>
    <x-slot:head>
        <tr>
            <th class="surgicare-table-th surgicare-table-cell-fit font-semibold">No</th>
            <th class="surgicare-table-th font-semibold">Nama Pasien</th>
            <th class="surgicare-table-th font-semibold">No. RM</th>
            <th class="surgicare-table-th font-semibold">Kamar/Bed</th>
            <th class="surgicare-table-th surgicare-table-cell-fit font-semibold">Usia</th>
            <th class="surgicare-table-th font-semibold">Diagnosa</th>
            <th class="surgicare-table-th font-semibold">Jenis Tindakan</th>
            <th class="surgicare-table-th surgicare-table-cell-fit font-semibold">Status Perawatan</th>
            <th class="surgicare-table-th surgicare-table-cell-fit font-semibold">Status</th>
            <th class="surgicare-table-th surgicare-table-cell-fit font-semibold">Status Guide</th>
        </tr>
    </x-slot:head>
    <x-slot:body>
        <tbody>
            <template x-if="filteredPatients().length === 0">
                <tr>
                    <td colspan="10" class="surgicare-table-td !max-w-none whitespace-normal px-4 py-10 text-center text-rs-text-secondary">
                        Belum ada pasien. Tambahkan pasien melalui Master Data Pasien.
                    </td>
                </tr>
            </template>
            <template x-for="(patient, index) in paginatedPatients()" :key="patient.slug">
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="surgicare-table-td surgicare-table-cell-fit text-rs-text-secondary" x-text="rowNumber(index)"></td>
                    <td class="surgicare-table-td">
                        <div class="flex items-center gap-2 min-w-0">
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-surgicare-brand-pale to-surgicare-brand-light text-surgicare-brand-dark text-xs font-bold uppercase"
                                x-text="patient.name.charAt(0)"
                            ></span>
                            <span class="font-medium text-rs-text-primary min-w-0" :title="patient.name" x-text="patient.name"></span>
                        </div>
                    </td>
                    <td class="surgicare-table-td tabular-nums" x-text="patient.medical_record"></td>
                    <td class="surgicare-table-td whitespace-nowrap tabular-nums" x-text="patient.room_bed"></td>
                    <td class="surgicare-table-td surgicare-table-cell-fit" x-text="patient.age + ' th'"></td>
                    <td class="surgicare-table-td" x-text="patient.diagnosis"></td>
                    <td class="surgicare-table-td" x-text="patient.procedure"></td>
                    <td class="surgicare-table-td surgicare-table-cell-fit">
                        <span
                            class="inline-flex whitespace-normal text-center rounded-full border px-2.5 py-0.5 text-xs font-semibold leading-tight"
                            :class="carePhaseBadgeClass(patient.care_phase)"
                            x-text="patient.care_phase_label"
                        ></span>
                    </td>
                    <td class="surgicare-table-td surgicare-table-cell-fit">
                        <span
                            class="inline-flex whitespace-normal text-center rounded-full border px-2.5 py-0.5 text-xs font-semibold leading-tight"
                            :class="statusBadgeClass(patient.checklist_status_tone)"
                            x-text="patient.checklist_status"
                        ></span>
                    </td>
                    <td class="surgicare-table-td surgicare-table-cell-fit">
                        <span
                            class="inline-flex whitespace-normal text-center rounded-full border px-2.5 py-0.5 text-xs font-semibold leading-tight"
                            :class="statusBadgeClass(patient.guide_status_tone)"
                            x-text="patient.guide_status"
                        ></span>
                        <template x-if="patient.guide_warning">
                            <span
                                class="ml-1 inline-flex rounded-full border px-2 py-0.5 text-xs font-semibold"
                                :class="patient.guide_warning === 'red' ? 'bg-rs-emergency-light text-rs-emergency-dark border-rs-emergency/30' : 'bg-rs-warning/20 text-rs-warning border-rs-warning/40'"
                                x-text="patient.guide_warning === 'red' ? '!' : '?'"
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
                    :disabled="page === 1"
                    @click="page--"
                >&lsaquo;</button>
                <template x-for="p in totalPages()" :key="p">
                    <button
                        type="button"
                        class="rounded-lg px-3 py-1 max-md:px-2 max-md:py-1 font-semibold"
                        :class="p === page ? 'bg-surgicare-brand-mid text-white' : 'border border-slate-200 text-rs-text-primary'"
                        @click="page = p"
                        x-text="p"
                    ></button>
                </template>
                <button
                    type="button"
                    class="rounded-lg border border-slate-200 px-3 py-1 max-md:px-2 max-md:py-1 disabled:opacity-40"
                    :disabled="page === totalPages().length"
                    @click="page++"
                >&rsaquo;</button>
            </div>
        </div>
    </x-slot:footer>
</x-surgicare.table-shell>
