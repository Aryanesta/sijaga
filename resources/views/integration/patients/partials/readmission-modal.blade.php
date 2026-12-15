<template x-teleport="body">
<div
    x-show="readmissionOpen"
    x-cloak
    @keydown.escape.window="readmissionOpen && closeReadmission()"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="readmission-title"
>
    <div class="absolute inset-0 bg-black/40" @click="closeReadmission()"></div>

    <x-mdp.modal-panel>
        <h2 id="readmission-title" class="text-lg font-bold text-slate-900 mb-2">Rawat ulang (re-admisi)</h2>
        <div class="mdp-modal-callout mb-4">
            Cari pasien yang sudah dipulangkan. Identitas (No. RM) tetap sama; sistem membuat
            <span class="font-semibold">episode rawat baru</span> dengan data keperawatan modul yang kosong.
        </div>

        <label for="readmission-search" class="relative mb-3 block">
            <span class="sr-only">Cari pasien untuk rawat ulang</span>
            <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
            <input
                id="readmission-search"
                type="search"
                x-model="readmissionSearch"
                placeholder="Cari nama atau No. RM..."
                class="mdp-filter-input w-full py-2.5 pl-10 pr-4 text-sm"
            />
        </label>

        <div class="max-h-48 overflow-y-auto rounded-xl border border-slate-200 divide-y divide-slate-100 mb-4">
            <template x-if="filteredReadmissionCandidates().length === 0">
                <p class="px-4 py-6 text-sm text-center text-slate-600">
                    Tidak ada pasien dipulangkan yang cocok. Pulangkan pasien aktif terlebih dahulu agar dapat di-rawat ulang.
                </p>
            </template>
            <template x-for="candidate in filteredReadmissionCandidates()" :key="candidate.slug">
                <button
                    type="button"
                    class="w-full text-left px-4 py-3 hover:bg-slate-50 transition-colors"
                    :class="readmissionSelected?.slug === candidate.slug ? 'bg-purple-50 ring-1 ring-inset ring-mdp-brand/30' : ''"
                    @click="selectReadmissionCandidate(candidate)"
                >
                    <p class="font-semibold text-rs-text-primary" x-text="candidate.name"></p>
                    <p class="text-xs text-rs-text-secondary">
                        No. RM <span x-text="candidate.medical_record"></span> ·
                        <span x-text="candidate.diagnosis"></span>
                    </p>
                </button>
            </template>
        </div>

        <template x-if="readmissionSelected">
            <div class="mdp-modal-callout mb-4">
                Episode baru: checklist, asuhan, MFS, dan edukasi pasien akan dimulai dari awal untuk periode rawat ini.
            </div>
        </template>

        <div class="flex justify-end gap-2">
            <button
                type="button"
                @click="closeReadmission()"
                class="mdp-btn-outline rounded-xl px-4 py-2.5 text-sm font-semibold"
            >
                Batal
            </button>
            <button
                type="button"
                class="mdp-btn-primary rounded-xl px-4 py-2.5 text-sm font-semibold disabled:opacity-40"
                :disabled="!readmissionSelected"
                @click="confirmReadmission()"
            >
                Mulai episode baru
            </button>
        </div>
    </x-mdp.modal-panel>
</div>
</template>
