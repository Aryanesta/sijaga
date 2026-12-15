<template x-teleport="body">
    <div
        x-show="sectionPublishModalOpen"
        x-cloak
        @keydown.escape.window="sectionPublishModalOpen && cancelSectionPublish()"
        class="fixed inset-0 z-[110] flex items-center justify-center p-4"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="fm-content-section-publish-title"
    >
        <div
            x-show="sectionPublishModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-black/40"
            @click="cancelSectionPublish()"
        ></div>
        <div
            x-show="sectionPublishModalOpen"
            x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0 scale-95 motion-reduce:scale-100"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 motion-reduce:scale-100"
            class="relative z-10 w-full max-w-lg ansafe-glass-card ansafe-surface rounded-xl p-6 shadow-lg"
            @click.stop
        >
            <h2 id="fm-content-section-publish-title" class="relative z-10 text-lg font-bold text-ansafe-brand-dark" x-text="sectionPublishModalTitle()"></h2>
            <p class="relative z-10 mt-2 text-sm text-rs-text-secondary leading-relaxed" x-text="sectionPublishModalBody()"></p>
            <div class="relative z-10 mt-6 grid grid-cols-2 gap-3">
                <button
                    type="button"
                    @click="cancelSectionPublish()"
                    class="ansafe-btn-outline block w-full rounded-xl px-3 py-2.5 text-sm font-semibold whitespace-nowrap"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="confirmSectionPublish()"
                    :disabled="saving"
                    class="ansafe-btn-primary block w-full rounded-xl px-3 py-2.5 text-sm font-semibold whitespace-nowrap disabled:opacity-60"
                >
                    <span x-text="saving ? 'Menyimpan…' : 'Ya, lanjutkan'"></span>
                </button>
            </div>
        </div>
    </div>
</template>
