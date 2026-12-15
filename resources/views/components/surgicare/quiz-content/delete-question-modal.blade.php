<template x-teleport="body">
    <div
        x-show="deleteQuestionModalOpen"
        x-cloak
        @keydown.escape.window="deleteQuestionModalOpen && cancelRemoveQuestion()"
        class="fixed inset-0 z-[110] flex items-center justify-center p-4"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="guide-quiz-delete-question-title"
    >
        <div
            x-show="deleteQuestionModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-black/40"
            @click="cancelRemoveQuestion()"
        ></div>
        <div
            x-show="deleteQuestionModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0 scale-95 motion-reduce:scale-100"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 motion-reduce:scale-100"
            class="relative z-10 w-full max-w-lg surgicare-glass-card surgicare-surface rounded-xl p-6 shadow-lg"
            @click.stop
        >
            <h2 id="guide-quiz-delete-question-title" class="relative z-10 text-lg font-bold text-surgicare-brand-dark">
                Hapus pertanyaan?
            </h2>
            <p class="relative z-10 mt-2 text-sm text-rs-text-secondary leading-relaxed">
                Pertanyaan
                <span
                    class="font-semibold text-rs-text-primary"
                    x-text="questionPendingDelete ? questionPreview(questionPendingDelete) : 'Pertanyaan belum diisi'"
                ></span>
                akan hilang dari daftar tab ini. Jika pasien sudah pernah menjawab, pertanyaan hanya disembunyikan di Cek Pemahaman; skor dan riwayat jawaban tidak dihapus dari sistem.
            </p>
            <div class="relative z-10 mt-6 grid grid-cols-2 gap-3">
                <button
                    type="button"
                    @click="cancelRemoveQuestion()"
                    class="block w-full rounded-xl border border-rs-border bg-rs-surface px-3 py-2.5 text-sm font-semibold text-rs-text-primary hover:bg-rs-background whitespace-nowrap"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="confirmRemoveQuestion()"
                    :disabled="saving"
                    class="block w-full rounded-xl bg-rs-emergency px-3 py-2.5 text-sm font-semibold text-white hover:opacity-90 whitespace-nowrap shadow-sm disabled:opacity-60"
                >
                    Ya, hapus
                </button>
            </div>
        </div>
    </div>
</template>
