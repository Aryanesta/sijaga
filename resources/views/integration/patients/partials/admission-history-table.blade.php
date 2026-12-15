<x-mdp.table-shell class="registry-readable-table registry-history-table" :minWidth="1320">
    <x-slot:colgroup>
        <colgroup>
            <col class="mdp-col-no" />
            <col class="mdp-col-name" />
            <col class="mdp-col-rm" />
            <col class="mdp-col-period" />
            <col class="mdp-col-room-bed" />
            <col class="mdp-col-diagnosis" />
            <col class="mdp-col-procedure-history" />
            <col class="mdp-col-episode-status" />
            <col class="mdp-col-action-history" />
        </colgroup>
    </x-slot:colgroup>
    <x-slot:head>
        <tr>
            <th class="mdp-table-th mdp-table-col-compact mdp-table-cell-fit font-semibold">No</th>
            <th class="mdp-table-th font-semibold">Nama Pasien</th>
            <th class="mdp-table-th mdp-table-col-compact font-semibold">No. RM</th>
            <th class="mdp-table-th mdp-table-period font-semibold">Periode Rawat</th>
            <th class="mdp-table-th font-semibold">Kamar/Bed</th>
            <th class="mdp-table-th font-semibold">Diagnosa</th>
            <th class="mdp-table-th font-semibold">Jenis Tindakan</th>
            <th class="mdp-table-th font-semibold">Status Episode</th>
            <th class="mdp-table-th mdp-table-cell-fit font-semibold">Aksi</th>
        </tr>
    </x-slot:head>
    <x-slot:body>
        <tbody>
            <template x-if="paginatedHistory().length === 0">
                <tr>
                    <td colspan="9" class="px-4 py-10 text-center text-rs-text-secondary !max-w-none whitespace-normal">
                        Belum ada riwayat rawat tercatat.
                    </td>
                </tr>
            </template>
            <template x-for="(episode, index) in paginatedHistory()" :key="episode.admission_id">
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="mdp-table-td mdp-table-col-compact mdp-table-cell-fit text-rs-text-secondary" x-text="historyRowNumber(index)"></td>
                    <td class="mdp-table-td font-medium text-rs-text-primary" :title="episode.patient_name" x-text="episode.patient_name"></td>
                    <td class="mdp-table-td mdp-table-col-compact tabular-nums" :title="episode.medical_record" x-text="episode.medical_record"></td>
                    <td
                        class="mdp-table-td mdp-table-period"
                        :title="formatEpisodePeriod(episode)"
                    >
                        <div class="inline-flex flex-col items-start gap-0.5 rounded-lg border border-slate-200/80 bg-slate-50/80 px-1.5 py-1 text-[11px] leading-tight tabular-nums">
                            <span
                                class="font-medium text-rs-text-primary"
                                x-text="formatEpisodeDateShort(episode.admitted_at)"
                            ></span>
                            <span class="h-px w-3 bg-slate-300" aria-hidden="true"></span>
                            <span
                                class="text-rs-text-secondary"
                                x-text="formatEpisodeDateShort(episode.closed_at)"
                            ></span>
                        </div>
                    </td>
                    <td class="mdp-table-td whitespace-nowrap" :title="episode.room_bed" x-text="episode.room_bed"></td>
                    <td class="mdp-table-td" :title="episode.diagnosis" x-text="episode.diagnosis"></td>
                    <td class="mdp-table-td" :title="episode.procedure" x-text="episode.procedure"></td>
                    <td class="mdp-table-td">
                        <span
                            class="inline-flex max-w-full whitespace-normal rounded-full border px-1.5 py-0.5 text-xs font-semibold bg-slate-50 text-rs-text-secondary border-slate-200"
                            :title="episode.episode_status_label"
                            x-text="episode.episode_status_label"
                        ></span>
                    </td>
                    <td class="mdp-table-td mdp-table-cell-fit">
                        <button
                            type="button"
                            class="mdp-table-action-btn"
                            title="Lihat ringkasan episode"
                            aria-label="Lihat ringkasan episode"
                            @click="showDetailStub()"
                        >
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </button>
                    </td>
                </tr>
            </template>
        </tbody>
    </x-slot:body>
    <x-slot:footer>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between px-4 py-3 border-t border-slate-200 text-sm text-rs-text-secondary">
            <p x-text="historyPaginationSummary()"></p>
            <div class="flex flex-wrap items-center justify-center gap-2 max-md:text-xs">
                <button
                    type="button"
                    class="rounded-lg border border-slate-200 px-3 py-1 max-md:px-2 max-md:py-1 disabled:opacity-40"
                    :disabled="historyPage === 1"
                    @click="historyPage--"
                >&lsaquo;</button>
                <template x-for="p in totalHistoryPages()" :key="'h-' + p">
                    <button
                        type="button"
                        class="rounded-lg px-3 py-1 max-md:px-2 max-md:py-1 font-semibold"
                        :class="p === historyPage ? 'bg-mdp-brand text-white' : 'border border-slate-200 text-rs-text-primary'"
                        @click="historyPage = p"
                        x-text="p"
                    ></button>
                </template>
                <button
                    type="button"
                    class="rounded-lg border border-slate-200 px-3 py-1 max-md:px-2 max-md:py-1 disabled:opacity-40"
                    :disabled="historyPage === totalHistoryPages().length"
                    @click="historyPage++"
                >&rsaquo;</button>
            </div>
        </div>
    </x-slot:footer>
</x-mdp.table-shell>
