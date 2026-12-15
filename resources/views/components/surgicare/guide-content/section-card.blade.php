<div
    class="surgicare-glass-card surgicare-surface rounded-xl overflow-hidden transition-[box-shadow,ring-color] duration-300 ease-out"
    :class="isSectionOpen(section.section_key) ? 'ring-1 ring-surgicare-brand-mid/30' : ''"
>
    <x-surgicare.guide-content.section-header />

    <div
        class="surgicare-guide-section-collapse grid"
        :class="isSectionOpen(section.section_key) ? 'surgicare-guide-section-collapse--open' : ''"
    >
        <div class="overflow-hidden min-h-0">
            <div
                class="surgicare-guide-section-collapse__content border-t border-rs-border px-5 py-5 space-y-6"
                :inert="!isSectionOpen(section.section_key)"
                :aria-hidden="!isSectionOpen(section.section_key)"
            >
                <x-surgicare.guide-content.section-panel-info />
                <x-surgicare.guide-content.section-panel-education />
                <x-surgicare.guide-content.section-panel-checklist />

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-rs-border">
                    <button
                        type="button"
                        class="text-sm font-semibold text-rs-emergency hover:underline"
                        @click="requestRemoveSection(section)"
                    >
                        Hapus materi
                    </button>
                    <button
                        type="button"
                        class="rounded-xl border border-surgicare-brand-mid px-4 py-2 text-sm font-semibold text-surgicare-brand-dark hover:bg-surgicare-brand-pale/30 transition-colors disabled:opacity-50"
                        :disabled="saving"
                        @click="saveCatalog({ intent: 'update_section' })"
                    >
                        Simpan materi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
