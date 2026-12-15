<template x-teleport="body">
    <div
        x-show="resetModalOpen"
        x-cloak
        @keydown.escape.window="resetModalOpen && cancelResetToDefault()"
        class="fixed inset-0 z-[110] flex items-center justify-center p-4"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="guide-content-reset-default-title"
    >
        <div
            x-show="resetModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-black/40"
            @click="cancelResetToDefault()"
        ></div>
        <div
            x-show="resetModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0 scale-95 motion-reduce:scale-100"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 motion-reduce:scale-100"
            class="relative z-10 w-full max-w-lg surgicare-glass-card surgicare-surface rounded-xl p-6 shadow-lg"
            @click.stop
        >
            <h2 id="guide-content-reset-default-title" class="relative z-10 text-lg font-bold text-surgicare-brand-dark">
                Reset ke default?
            </h2>
            <p class="relative z-10 mt-2 text-sm text-rs-text-secondary leading-relaxed">
                Pengaturan halaman dan semua materi pada tab ini dikembalikan ke konten awal. Materi kustom akan dihapus. Perubahan yang belum disimpan akan hilang. Materi yang sudah pernah diisi pasien hanya disembunyikan di portal; riwayat jawaban tetap tersimpan.
            </p>
            <div class="relative z-10 mt-6 grid grid-cols-2 gap-3">
                <button
                    type="button"
                    @click="cancelResetToDefault()"
                    class="block w-full rounded-xl border border-rs-border bg-rs-surface px-3 py-2.5 text-sm font-semibold text-rs-text-primary hover:bg-rs-background whitespace-nowrap"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="confirmResetToDefault()"
                    class="block w-full rounded-xl bg-rs-emergency px-3 py-2.5 text-sm font-semibold text-white hover:opacity-90 whitespace-nowrap shadow-sm disabled:opacity-50"
                    :disabled="saving"
                >
                    Reset ke default
                </button>
            </div>
        </div>
    </div>
</template>
