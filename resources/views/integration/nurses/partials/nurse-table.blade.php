<x-mdp.table-shell class="registry-readable-table" :minWidth="1100">
    <x-slot:colgroup>
        <colgroup>
            <col class="mdp-col-no" />
            <col class="mdp-col-name" />
            <col class="mdp-col-rm" />
            <col class="mdp-col-room-bed" />
            <col class="mdp-col-room-bed" />
            <col class="mdp-col-care-status" />
            <col class="mdp-col-action" />
        </colgroup>
    </x-slot:colgroup>
    <x-slot:head>
        <tr>
            <th class="mdp-table-th mdp-table-col-compact mdp-table-cell-fit font-semibold">No</th>
            <th class="mdp-table-th font-semibold">Nama</th>
            <th class="mdp-table-th mdp-table-col-compact font-semibold">Username</th>
            <th class="mdp-table-th font-semibold">NIP / ID Pegawai</th>
            <th class="mdp-table-th font-semibold">Unit</th>
            <th class="mdp-table-th font-semibold">Status kata sandi</th>
            <th class="mdp-table-th mdp-table-cell-fit font-semibold">Aksi</th>
        </tr>
    </x-slot:head>
    <x-slot:body>
        <tbody>
            <template x-if="paginatedNurses().length === 0">
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-rs-text-secondary !max-w-none whitespace-normal">
                        Belum ada akun perawat.
                    </td>
                </tr>
            </template>
            <template x-for="(nurse, index) in paginatedNurses()" :key="nurse.id">
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="mdp-table-td mdp-table-col-compact mdp-table-cell-fit text-rs-text-secondary" x-text="rowNumber(index)"></td>
                    <td class="mdp-table-td font-medium text-rs-text-primary" :title="nurse.name" x-text="nurse.name"></td>
                    <td class="mdp-table-td mdp-table-col-compact tabular-nums" :title="nurse.username" x-text="nurse.username"></td>
                    <td class="mdp-table-td" :title="displayField(nurse.license_number)" x-text="displayField(nurse.license_number)"></td>
                    <td class="mdp-table-td" :title="displayField(nurse.work_unit)" x-text="displayField(nurse.work_unit)"></td>
                    <td class="mdp-table-td">
                        <button
                            type="button"
                            class="inline-flex max-w-full whitespace-normal text-left rounded-full border px-2 py-0.5 text-xs font-semibold"
                            :class="passwordCredentialBadgeClass(nurse.password_credential_tone)"
                            @click="openPasswordCredentialModal(nurse)"
                            x-text="nurse.password_credential_label ?? '—'"
                        ></button>
                    </td>
                    <td class="mdp-table-td mdp-table-cell-fit">
                        <div class="flex items-center gap-1">
                            <button
                                type="button"
                                class="mdp-table-action-btn"
                                title="Ubah data perawat"
                                aria-label="Ubah data perawat"
                                @click="openEditForm(nurse)"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button
                                type="button"
                                class="mdp-table-action-btn text-rs-emergency hover:bg-red-50"
                                title="Hapus data perawat"
                                aria-label="Hapus data perawat"
                                @click="removeNurse(nurse)"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            </template>
        </tbody>
    </x-slot:body>
    <x-slot:footer>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between px-4 py-3 border-t border-slate-200 bg-slate-50/50 text-sm text-rs-text-secondary">
            <p x-text="paginationSummary()"></p>
            <div class="flex flex-wrap items-center gap-1" x-show="totalPages().length > 1">
                <template x-for="pageNumber in totalPages()" :key="pageNumber">
                    <button
                        type="button"
                        class="min-w-[2rem] rounded-lg px-2 py-1 text-xs font-semibold transition-colors"
                        :class="page === pageNumber ? 'bg-nurse-brand text-white' : 'hover:bg-slate-200 text-rs-text-primary'"
                        @click="page = pageNumber"
                        x-text="pageNumber"
                    ></button>
                </template>
            </div>
        </div>
    </x-slot:footer>
</x-mdp.table-shell>
