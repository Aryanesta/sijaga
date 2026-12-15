@php
    $tableRows = collect($rows)->map(function (array $row) {
        $slug = $row['slug'];

        return array_merge($row, [
            'pre_op_checklist_url' => route('apps.surgicare.monitoring.pre-operative-checklist', $slug),
            'post_op_checklist_url' => route('apps.surgicare.monitoring.post-operative-checklist', $slug),
            'family_checklist_url' => route('apps.surgicare.monitoring.family-checklist', $slug),
            'pre_op_quiz_url' => route('apps.surgicare.monitoring.understanding-check', ['patient' => $slug, 'tab' => 'pre']),
            'post_op_quiz_url' => route('apps.surgicare.monitoring.understanding-check', ['patient' => $slug, 'tab' => 'post']),
        ]);
    })->values()->all();
@endphp

<x-surgicare-layout pageTitle="Monitoring Edukasi">
    <div
        x-data="surgicareMonitoringTable(@js($tableRows))"
        class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] gap-4"
    >
        <label class="relative shrink-0">
            <span class="sr-only">Cari pasien</span>
            <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
            <input
                type="text"
                inputmode="search"
                x-model="search"
                placeholder="Cari nama pasien / No. RM..."
                class="surgicare-filter-input w-full py-2.5 pl-10 pr-4"
            />
        </label>

        <div class="flex flex-1 flex-col min-h-0">
        <x-surgicare.table-shell minWidth="1180" class="flex-1 min-h-0">
            <x-slot:colgroup>
                <colgroup>
                    <col class="surgicare-col-no" />
                    <col />
                    <col class="surgicare-col-rm" />
                    <col class="surgicare-col-room-bed" />
                    <col />
                    <col />
                    <col />
                    <col />
                    <col />
                </colgroup>
            </x-slot:colgroup>
            <x-slot:head>
                <tr>
                    <th class="surgicare-table-th surgicare-table-cell-fit font-semibold">No</th>
                    <th class="surgicare-table-th font-semibold">Nama Pasien</th>
                    <th class="surgicare-table-th font-semibold">No. RM</th>
                    <th class="surgicare-table-th font-semibold">Kamar/Bed</th>
                    <th class="surgicare-table-th font-semibold">Checklist Pre-operasi</th>
                    <th class="surgicare-table-th font-semibold">Quiz Pre-operasi</th>
                    <th class="surgicare-table-th font-semibold">Checklist Post-operasi</th>
                    <th class="surgicare-table-th font-semibold">Quiz Post-operasi</th>
                    <th class="surgicare-table-th font-semibold">Checklist Keluarga</th>
                </tr>
            </x-slot:head>
            <x-slot:body>
                <tbody>
                    <template x-if="rows.length === 0">
                        <tr>
                            <td colspan="9" class="surgicare-table-td !max-w-none whitespace-normal px-4 py-8 text-center text-rs-text-secondary">
                                Belum ada pasien terdaftar.
                            </td>
                        </tr>
                    </template>
                    <template x-if="rows.length > 0 && filteredRows().length === 0">
                        <tr>
                            <td colspan="9" class="surgicare-table-td !max-w-none whitespace-normal px-4 py-8 text-center text-rs-text-secondary">
                                Tidak ada pasien yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </template>
                    <template x-for="(row, index) in paginatedRows()" :key="row.slug">
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="surgicare-table-td surgicare-table-cell-fit text-rs-text-secondary tabular-nums" x-text="rowNumber(index)"></td>
                            <td class="surgicare-table-td font-medium" x-text="row.name"></td>
                            <td class="surgicare-table-td tabular-nums" x-text="row.medical_record"></td>
                            <td class="surgicare-table-td whitespace-nowrap tabular-nums" x-text="row.room_bed"></td>
                            <td class="surgicare-table-td">
                                <a
                                    :href="row.pre_op_checklist_url"
                                    class="inline-flex flex-col gap-0.5 rounded-lg cursor-pointer hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary"
                                    title="Lihat detail"
                                >
                                    <span
                                        class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                        :class="statusBadgeClass(statusTone(row.pre_op_status))"
                                        x-text="row.pre_op_status"
                                    ></span>
                                    <span x-show="row.pre_op_at" class="text-xs text-rs-text-secondary" x-text="row.pre_op_at"></span>
                                </a>
                            </td>
                            <td class="surgicare-table-td">
                                <a
                                    :href="row.pre_op_quiz_url"
                                    class="inline-flex flex-col gap-0.5 rounded-lg cursor-pointer hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary"
                                    title="Lihat detail"
                                >
                                    <span
                                        class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                        :class="statusBadgeClass(statusTone(row.pre_op_quiz_status))"
                                        x-text="row.pre_op_quiz_status"
                                    ></span>
                                    <span
                                        x-show="quizSubtitle(row, 'pre')"
                                        class="text-xs text-rs-text-secondary"
                                        x-text="quizSubtitle(row, 'pre')"
                                    ></span>
                                </a>
                            </td>
                            <td class="surgicare-table-td">
                                <a
                                    :href="row.post_op_checklist_url"
                                    class="inline-flex flex-col gap-0.5 rounded-lg cursor-pointer hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary"
                                    title="Lihat detail"
                                >
                                    <span
                                        class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                        :class="statusBadgeClass(statusTone(row.post_op_status))"
                                        x-text="row.post_op_status"
                                    ></span>
                                    <span x-show="row.post_op_at" class="text-xs text-rs-text-secondary" x-text="row.post_op_at"></span>
                                </a>
                            </td>
                            <td class="surgicare-table-td">
                                <a
                                    :href="row.post_op_quiz_url"
                                    class="inline-flex flex-col gap-0.5 rounded-lg cursor-pointer hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary"
                                    title="Lihat detail"
                                >
                                    <span
                                        class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                        :class="statusBadgeClass(statusTone(row.post_op_quiz_status))"
                                        x-text="row.post_op_quiz_status"
                                    ></span>
                                    <span
                                        x-show="quizSubtitle(row, 'post')"
                                        class="text-xs text-rs-text-secondary"
                                        x-text="quizSubtitle(row, 'post')"
                                    ></span>
                                </a>
                            </td>
                            <td class="surgicare-table-td">
                                <a
                                    :href="row.family_checklist_url"
                                    class="inline-flex flex-col gap-0.5 rounded-lg cursor-pointer hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary"
                                    title="Lihat detail"
                                >
                                    <span
                                        class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                        :class="statusBadgeClass(statusTone(row.family_status))"
                                        x-text="row.family_status"
                                    ></span>
                                    <span x-show="row.family_at" class="text-xs text-rs-text-secondary" x-text="row.family_at"></span>
                                </a>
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
        </div>
    </div>
</x-surgicare-layout>
