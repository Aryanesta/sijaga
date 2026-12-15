<template x-teleport="body">
    <div
        x-show="leaveModalOpen"
        x-cloak
        class="fixed inset-0 z-[110] flex items-center justify-center p-4"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="ansafe-unsaved-leave-title"
    >
        <div
            class="absolute inset-0 bg-black/50"
            @click="cancelUnsavedLeave()"
        ></div>
        <div
            class="relative z-10 w-full max-w-lg rounded-2xl border border-rs-border bg-rs-surface p-6 shadow-xl"
            @click.stop
        >
            <h2 id="ansafe-unsaved-leave-title" class="text-lg font-bold text-rs-text-primary">
                Perubahan belum disimpan
            </h2>
            <p class="mt-2 text-sm text-rs-text-secondary leading-relaxed">
                Anda memiliki perubahan yang belum disimpan. Simpan terlebih dahulu atau tinggalkan halaman dan buang perubahan.
            </p>
            <div class="mt-6 grid grid-cols-3 gap-2">
                <button
                    type="button"
                    @click="cancelUnsavedLeave()"
                    class="rounded-xl border border-rs-border px-2 py-2.5 text-xs font-semibold text-rs-text-primary hover:bg-rs-background sm:px-3 sm:text-sm whitespace-nowrap"
                >
                    Kembali mengedit
                </button>
                <button
                    type="button"
                    @click="confirmUnsavedLeave()"
                    class="rounded-xl border border-rs-border px-2 py-2.5 text-xs font-semibold text-rs-emergency hover:bg-rs-background sm:px-3 sm:text-sm whitespace-nowrap"
                >
                    Tinggalkan tanpa simpan
                </button>
                <button
                    type="button"
                    @click="saveUnsavedLeave()"
                    class="rounded-xl bg-amber-600 px-2 py-2.5 text-xs font-semibold text-white hover:bg-amber-700 sm:px-3 sm:text-sm whitespace-nowrap"
                >
                    Simpan
                </button>
            </div>
        </div>
    </div>
</template>
