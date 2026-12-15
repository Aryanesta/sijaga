<div
    x-data="ansafePatientTable(@js($patients), @js(array_filter([
        'serverListUrl' => $patientListDataUrl ?? null,
        'listMeta' => $patientListMeta ?? null,
    ], fn ($value) => $value !== null)))"
    @class([
        'flex flex-1 flex-col min-h-0',
        'gap-4' => $showFilters ?? true,
    ])
>
    @if ($showFilters ?? true)
        @include('apps.ansafe.partials.patient-filters', ['roomOptions' => $roomOptions])
    @endif

    <div class="flex flex-1 flex-col min-h-0">
    <x-ansafe.table-shell class="registry-readable-table flex-1 min-h-0" :minWidth="1100">
        <x-slot:colgroup>
            <colgroup>
                <col class="ansafe-col-no" />
                <col class="ansafe-col-name" />
                <col class="ansafe-col-rm" />
                <col class="ansafe-col-age" />
                <col class="ansafe-col-room-bed" />
                <col class="ansafe-col-diagnosis" />
                <col class="ansafe-col-family-monitoring" />
                <col class="ansafe-col-education-video" />
            </colgroup>
        </x-slot:colgroup>
        <x-slot:head>
            <tr>
                <template x-for="column in columns" :key="column.key">
                    <th
                        class="ansafe-table-th font-semibold"
                        :class="column.headerClass"
                        x-text="column.label"
                    ></th>
                </template>
            </tr>
        </x-slot:head>
        <x-slot:body>
            <tbody x-show="!isLoading && !listLoading">
                <template x-for="(patient, index) in paginatedPatients()" :key="patient.slug">
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="ansafe-table-td text-rs-text-secondary" :class="columns[0].cellClass" x-text="rowNumber(index)"></td>
                        <td class="ansafe-table-td">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-ansafe-stat-patient-from to-ansafe-stat-patient-to text-ansafe-stat-patient-text text-xs font-bold" x-text="patient.name.charAt(0)"></span>
                                <span class="font-medium text-rs-text-primary min-w-0" :title="patient.name" x-text="patient.name"></span>
                            </div>
                        </td>
                        <td class="ansafe-table-td" :class="columns[2].cellClass" :title="cellTitle(patient, 'medical_record')" x-text="patient.medical_record"></td>
                        <td class="ansafe-table-td" :class="columns[3].cellClass" :title="cellTitle(patient, 'age')" x-text="patient.age + ' th'"></td>
                        <td class="ansafe-table-td" :class="columns[4].cellClass" :title="cellTitle(patient, 'room_bed')" x-text="patient.room + ' / ' + patient.bed"></td>
                        <td class="ansafe-table-td" :title="cellTitle(patient, 'diagnosis')" x-text="patient.diagnosis"></td>
                        <td class="ansafe-table-td" :class="columns[6].cellClass">
                            <span
                                class="inline-flex max-w-full rounded-full border px-2.5 py-0.5 text-xs font-semibold shadow-sm backdrop-blur-sm bg-gradient-to-r truncate"
                                :class="familyMonitoringBadgeClass(patient)"
                                :title="familyMonitoringLabel(patient) + (patient.family_monitoring_percent ? ' (' + patient.family_monitoring_percent + '%)' : '')"
                                x-text="familyMonitoringLabel(patient)"
                            ></span>
                        </td>
                        <td class="ansafe-table-td" :class="columns[7].cellClass">
                            <span
                                class="inline-flex max-w-full rounded-full border px-2.5 py-0.5 text-xs font-semibold shadow-sm backdrop-blur-sm bg-gradient-to-r truncate"
                                :class="educationVideoBadgeClass(patient)"
                                :title="educationVideoLabel(patient) + (patient.education_video_percent ? ' (' + patient.education_video_percent + '%)' : '')"
                                x-text="educationVideoLabel(patient)"
                            ></span>
                        </td>
                    </tr>
                </template>
            </tbody>
            <tbody x-show="isLoading || listLoading" x-cloak>
                <template x-for="row in skeletonRowCount" :key="row">
                    <tr class="ansafe-table-skeleton-row">
                        <template x-for="column in columns" :key="column.key">
                            <td class="ansafe-table-td" :class="column.cellClass">
                                <div class="ansafe-skeleton-block" aria-hidden="true"></div>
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
                        :disabled="page === 1 || isLoading || listLoading"
                        @click="page--"
                    >&lsaquo;</button>
                    <template x-for="p in totalPages()" :key="p">
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1 max-md:px-2 max-md:py-1 font-semibold"
                            :class="p === page ? 'bg-ansafe-brand text-white' : 'border border-slate-200 text-rs-text-primary'"
                            :disabled="isLoading || listLoading"
                            @click="page = p"
                            x-text="p"
                        ></button>
                    </template>
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 px-3 py-1 max-md:px-2 max-md:py-1 disabled:opacity-40"
                        :disabled="page === totalPages().length || isLoading || listLoading"
                        @click="page++"
                    >&rsaquo;</button>
                </div>
            </div>
        </x-slot:footer>
    </x-ansafe.table-shell>
    </div>
</div>
