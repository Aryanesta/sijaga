<div class="flex flex-1 flex-col min-h-0">
    <x-angsmart.table-shell class="registry-readable-table flex-1 min-h-0" :minWidth="1050">
        <x-slot:colgroup>
            <colgroup>
                <col class="angsmart-col-no" />
                <col class="angsmart-col-name" />
                <col class="angsmart-col-rm" />
                <col class="angsmart-col-age" />
                <col class="angsmart-col-room-bed" />
                <col class="angsmart-col-diagnosis" />
                <col class="angsmart-col-care-status" />
                <col class="angsmart-col-action" />
            </colgroup>
        </x-slot:colgroup>
        <x-slot:head>
            <tr>
                <template x-for="column in columns" :key="column.key">
                    <th
                        class="angsmart-table-th font-semibold"
                        :class="column.headerClass"
                        x-text="column.label"
                    ></th>
                </template>
            </tr>
        </x-slot:head>
        <x-slot:body>
            <tbody x-show="!isLoading">
                <template x-for="(patient, index) in paginatedPatients()" :key="patient.slug">
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="angsmart-table-td text-rs-text-secondary" :class="columns[0].cellClass" x-text="rowNumber(index)"></td>
                        <td class="angsmart-table-td">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-angsmart-stat-primary-from to-angsmart-stat-primary-to text-angsmart-brand-dark text-xs font-bold" x-text="patient.name.charAt(0)"></span>
                                <span class="font-medium text-rs-text-primary min-w-0" :title="patient.name" x-text="patient.name"></span>
                            </div>
                        </td>
                        <td class="angsmart-table-td" :class="columns[2].cellClass" :title="cellTitle(patient, 'medical_record')" x-text="patient.medical_record"></td>
                        <td class="angsmart-table-td" :class="columns[3].cellClass" :title="cellTitle(patient, 'age')" x-text="patient.age + ' th'"></td>
                        <td class="angsmart-table-td" :class="columns[4].cellClass" :title="cellTitle(patient, 'room_bed')" x-text="patient.room + ' / ' + patient.bed"></td>
                        <td class="angsmart-table-td" :title="cellTitle(patient, 'diagnosis')" x-text="patient.diagnosis"></td>
                        <td class="angsmart-table-td" :class="columns[6].cellClass">
                            <span
                                class="inline-flex max-w-full whitespace-normal text-center rounded-full border px-2.5 py-0.5 text-xs font-semibold leading-tight"
                                :class="careStatusBadge(patient).badgeClass"
                                :title="careStatusBadge(patient).label"
                                x-text="careStatusBadge(patient).label"
                            ></span>
                        </td>
                        <td class="angsmart-table-td" :class="columns[7].cellClass">
                            <div class="flex items-center gap-1">
                                <a
                                    class="angsmart-table-action-btn"
                                    :href="`{{ url('/apps/angsmart/patients') }}/${patient.slug}/nursing-care`"
                                    title="Detail asuhan"
                                    aria-label="Detail asuhan"
                                >
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <a
                                    class="angsmart-table-action-btn"
                                    :href="`{{ route('apps.angsmart.handover.index') }}?tab=handover&patient=${encodeURIComponent(patient.slug)}`"
                                    title="Laporan keperawatan"
                                    aria-label="Laporan keperawatan"
                                >
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
            <tbody x-show="isLoading" x-cloak>
                <template x-for="row in skeletonRowCount" :key="row">
                    <tr class="angsmart-table-skeleton-row">
                        <template x-for="column in columns" :key="column.key">
                            <td class="angsmart-table-td" :class="column.cellClass">
                                <div class="angsmart-skeleton-block" aria-hidden="true"></div>
                            </td>
                        </template>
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
                        :disabled="page === 1 || isLoading"
                        @click="page--"
                    >&lsaquo;</button>
                    <template x-for="p in totalPages()" :key="p">
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1 max-md:px-2 max-md:py-1 font-semibold"
                            :class="p === page ? 'bg-angsmart-brand text-white' : 'border border-slate-200 text-rs-text-primary'"
                            :disabled="isLoading"
                            @click="page = p"
                            x-text="p"
                        ></button>
                    </template>
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 px-3 py-1 max-md:px-2 max-md:py-1 disabled:opacity-40"
                        :disabled="page === totalPages().length || isLoading"
                        @click="page++"
                    >&rsaquo;</button>
                </div>
            </div>
        </x-slot:footer>
    </x-angsmart.table-shell>
</div>
