<x-mdp.table-shell class="registry-readable-table" :minWidth="1680">
    <x-slot:colgroup>
        <colgroup>
            <col class="mdp-col-no" />
            <col class="mdp-col-name" />
            <col class="mdp-col-rm" />
            <col class="mdp-col-age" />
            <col class="mdp-col-room-bed" />
            <col class="mdp-col-diagnosis" />
            <col class="mdp-col-procedure" />
            <col class="mdp-col-care-status" />
            <col class="mdp-col-status-modul" />
            <col class="mdp-col-care-status" />
            <col class="mdp-col-action" />
        </colgroup>
    </x-slot:colgroup>
    <x-slot:head>
        <tr>
            <th class="mdp-table-th mdp-table-col-compact mdp-table-cell-fit font-semibold">No</th>
            <th class="mdp-table-th font-semibold">Nama Pasien</th>
            <th class="mdp-table-th mdp-table-col-compact font-semibold">No. RM</th>
            <th class="mdp-table-th mdp-table-col-compact mdp-table-cell-fit font-semibold">Usia</th>
            <th class="mdp-table-th font-semibold">Kamar/Bed</th>
            <th class="mdp-table-th font-semibold">Diagnosa</th>
            <th class="mdp-table-th font-semibold">Jenis Tindakan</th>
            <th class="mdp-table-th font-semibold">Status Pasien</th>
            <th class="mdp-table-th mdp-table-cell-wrap font-semibold">Status Modul</th>
            <th class="mdp-table-th font-semibold">Status kata sandi</th>
            <th class="mdp-table-th mdp-table-cell-fit font-semibold">Aksi</th>
        </tr>
    </x-slot:head>
    <x-slot:body>
        <tbody>
            <template x-if="paginatedPatients().length === 0">
                <tr>
                    <td colspan="11" class="px-4 py-10 text-center text-rs-text-secondary !max-w-none whitespace-normal">
                        Tidak ada pasien aktif.
                    </td>
                </tr>
            </template>
            <template x-for="(patient, index) in paginatedPatients()" :key="patient.admission_id ?? patient.id">
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="mdp-table-td mdp-table-col-compact mdp-table-cell-fit text-rs-text-secondary" x-text="rowNumber(index)"></td>
                    <td class="mdp-table-td font-medium text-rs-text-primary" :title="patient.name" x-text="patient.name"></td>
                    <td class="mdp-table-td mdp-table-col-compact tabular-nums" :title="patient.medical_record" x-text="patient.medical_record"></td>
                    <td class="mdp-table-td mdp-table-col-compact mdp-table-cell-fit" x-text="displayAge(patient)"></td>
                    <td class="mdp-table-td whitespace-nowrap" :title="patient.room_bed" x-text="patient.room_bed"></td>
                    <td class="mdp-table-td" :title="patient.diagnosis" x-text="patient.diagnosis"></td>
                    <td class="mdp-table-td" :title="patient.procedure" x-text="patient.procedure"></td>
                    <td class="mdp-table-td">
                        <template x-if="patient.phase_status === 'INPATIENT_CARE'">
                            <span
                                class="mdp-care-phase-badge inline-flex max-w-full flex-col items-center rounded-full border px-1.5 py-0.5 text-xs font-semibold whitespace-normal text-center leading-tight"
                                :class="carePhaseBadgeClass(patient.phase_status)"
                                title="Dalam Keperawatan"
                            >
                                <span>Dalam</span>
                                <span>Keperawatan</span>
                            </span>
                        </template>
                        <template x-if="patient.phase_status !== 'INPATIENT_CARE'">
                            <span
                                class="mdp-care-phase-badge inline-flex max-w-full whitespace-normal text-center rounded-full border px-1.5 py-0.5 text-xs font-semibold leading-tight"
                                :class="carePhaseBadgeClass(patient.phase_status)"
                                :title="displayPhase(patient.phase_status)"
                                x-text="displayPhase(patient.phase_status)"
                            ></span>
                        </template>
                    </td>
                    <td class="mdp-table-td mdp-table-cell-wrap">
                        <div class="flex flex-wrap gap-1 max-w-full">
                            <span
                                class="inline-flex max-w-full whitespace-normal rounded-full border px-1.5 py-0.5 text-[10px] font-semibold leading-tight text-center"
                                :class="statusBadgeClass(patient.op_phase_tone)"
                                :title="'Fase OP: ' + patient.op_phase_label"
                                x-text="patient.op_phase_label"
                            ></span>
                            <span
                                class="inline-flex max-w-full whitespace-normal rounded-full border px-1.5 py-0.5 text-[10px] font-semibold leading-tight text-center"
                                :class="statusBadgeClass(patient.nursing_status_tone)"
                                :title="'Asuhan: ' + patient.nursing_status_label"
                                x-text="patient.nursing_status_label"
                            ></span>
                            <span
                                class="inline-flex max-w-full whitespace-normal rounded-full border px-1.5 py-0.5 text-[10px] font-semibold leading-tight text-center"
                                :class="statusBadgeClass(patient.education_status_tone)"
                                :title="'Edukasi: ' + patient.education_status_label"
                                x-text="patient.education_status_label"
                            ></span>
                        </div>
                    </td>
                    <td class="mdp-table-td">
                        <button
                            type="button"
                            class="inline-flex max-w-full whitespace-normal text-left rounded-full border px-2 py-0.5 text-xs font-semibold"
                            :class="passwordCredentialBadgeClass(patient.password_credential_tone)"
                            @click="openPasswordCredentialModal(patient)"
                            x-text="patient.password_credential_label ?? '—'"
                        ></button>
                    </td>
                    <td class="mdp-table-td mdp-table-cell-fit">
                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                class="mdp-table-action-btn"
                                title="Ubah data pasien"
                                aria-label="Ubah data pasien"
                                @click="openEditForm(patient)"
                            >
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button
                                type="button"
                                class="mdp-table-action-btn mdp-table-action-btn--accent"
                                title="Pulangkan pasien"
                                aria-label="Pulangkan pasien"
                                @click="openDischargeConfirm(patient)"
                            >
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </div>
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
                        :class="p === page ? 'bg-mdp-brand text-white' : 'border border-slate-200 text-rs-text-primary'"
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
</x-mdp.table-shell>
