<x-mdp.table-shell class="registry-readable-table mdp-password-attention-table" :minWidth="0">
    <x-slot:colgroup>
        <colgroup>
            <col class="mdp-col-no" />
            <col class="mdp-col-name" />
            <col class="mdp-col-password-status" />
        </colgroup>
    </x-slot:colgroup>
    <x-slot:head>
        <tr>
            <th class="mdp-table-th mdp-table-col-compact mdp-table-cell-fit font-semibold">No</th>
            <th class="mdp-table-th font-semibold">Nama</th>
            <th class="mdp-table-th mdp-table-cell-wrap font-semibold max-md:text-xs max-md:leading-snug">
                <span class="md:hidden">Status</span>
                <span class="hidden md:inline">Status kata sandi</span>
            </th>
        </tr>
    </x-slot:head>
    <x-slot:body>
        <tbody>
            <template x-if="rows.length === 0">
                <tr>
                    <td colspan="3" class="px-4 py-10 text-center text-rs-text-secondary !max-w-none whitespace-normal">
                        Tidak ada akun yang memerlukan tindakan kata sandi.
                    </td>
                </tr>
            </template>
            <template x-for="(row, index) in rows" :key="row.portal_user_id ?? index">
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="mdp-table-td mdp-table-col-compact mdp-table-cell-fit text-rs-text-secondary" x-text="row.no ?? (index + 1)"></td>
                    <td class="mdp-table-td font-medium text-rs-text-primary" :title="row.name" x-text="row.name"></td>
                    <td class="mdp-table-td mdp-table-cell-wrap align-top">
                        <button
                            type="button"
                            class="mdp-password-credential-badge inline-flex w-auto max-w-full whitespace-normal text-center rounded-full border px-1.5 py-0.5 text-[10px] leading-tight font-semibold sm:px-2 sm:text-xs"
                            :class="passwordCredentialBadgeClass(row.password_credential_tone)"
                            @click="openPasswordCredentialModal(row)"
                            x-text="row.password_credential_label ?? '—'"
                        ></button>
                    </td>
                </tr>
            </template>
        </tbody>
    </x-slot:body>
</x-mdp.table-shell>
