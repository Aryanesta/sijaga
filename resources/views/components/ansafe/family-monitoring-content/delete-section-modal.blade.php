<template x-teleport="body">
    <div
        x-show="deleteSectionModalOpen"
        x-cloak
        @keydown.escape.window="deleteSectionModalOpen && cancelRemoveSection()"
        class="fixed inset-0 z-[110] flex items-center justify-center p-4"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="fm-content-delete-section-title"
    >
        <div
            x-show="deleteSectionModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-black/40"
            @click="cancelRemoveSection()"
        ></div>
        <div
            x-show="deleteSectionModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0 scale-95 motion-reduce:scale-100"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 motion-reduce:scale-100"
            class="relative z-10 w-full max-w-lg ansafe-glass-card ansafe-surface rounded-xl p-6 shadow-lg"
            @click.stop
        >
            <h2 id="fm-content-delete-section-title" class="relative z-10 text-lg font-bold text-ansafe-brand-dark">
                Hapus materi?
            </h2>
            <p class="relative z-10 mt-2 text-sm text-rs-text-secondary leading-relaxed">
                Materi
                <span class="font-semibold text-rs-text-primary" x-text="sectionPendingDelete?.title || 'Judul belum diisi'"></span>
                akan hilang dari daftar. Jika keluarga sudah pernah mengisi checklist, materi hanya disembunyikan di portal; riwayat jawaban tetap tersimpan.
            </p>
            <div class="relative z-10 mt-6 grid grid-cols-2 gap-3">
                <button
                    type="button"
                    @click="cancelRemoveSection()"
                    class="ansafe-btn-outline block w-full rounded-xl px-3 py-2.5 text-sm font-semibold whitespace-nowrap"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="confirmRemoveSection()"
                    :disabled="saving"
                    class="block w-full rounded-xl bg-rs-emergency px-3 py-2.5 text-sm font-semibold text-white hover:opacity-90 whitespace-nowrap shadow-sm disabled:opacity-60"
                >
                    Ya, hapus
                </button>
            </div>
        </div>
    </div>
</template>
