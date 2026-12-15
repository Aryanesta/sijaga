<div
    class="relative flex w-full items-start gap-3 px-5 py-4"
    :aria-expanded="isSectionOpen(section.section_key)"
>
    <button
        type="button"
        class="absolute inset-0 z-0 transition-colors hover:bg-rs-background/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-surgicare-brand-mid/40"
        :class="isSectionOpen(section.section_key) ? 'rounded-t-xl' : 'rounded-xl'"
        :aria-label="isSectionOpen(section.section_key) ? 'Tutup materi' : 'Buka materi'"
        @click="toggleSection(section.section_key)"
    ></button>
    <div class="relative z-10 flex min-w-0 flex-1 items-start gap-3 pointer-events-none">
        <span
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-surgicare-brand-pale/50 text-sm font-bold uppercase text-surgicare-brand-dark"
            x-text="sectionLetter(index)"
        ></span>
        <div class="min-w-0">
            <p class="text-xs font-medium text-rs-text-secondary">
                Materi <span x-text="sectionNumber(index)"></span>
            </p>
            <p class="mt-0.5 font-semibold text-rs-text-primary truncate" x-text="section.title || 'Judul belum diisi'"></p>
            <div class="mt-2">
                <span
                    class="inline-flex rounded-full bg-rs-background px-2.5 py-0.5 text-xs font-medium text-rs-text-secondary"
                    x-text="checklistLabel(section)"
                ></span>
            </div>
        </div>
    </div>
    <label
        class="relative z-20 shrink-0 max-w-[11rem] sm:max-w-none flex items-start gap-2 text-xs text-rs-text-secondary cursor-pointer pt-1 pointer-events-auto"
        @click.stop
    >
        <input
            type="checkbox"
            class="mt-0.5 rounded border-rs-border text-surgicare-brand-mid focus:ring-surgicare-brand-mid/40"
            :checked="section.is_published"
            :disabled="saving"
            @click.prevent="requestSectionPublishToggle(section)"
        />
        <span class="leading-snug font-medium text-rs-text-primary">Terbitkan</span>
    </label>
    <span
        class="relative z-10 shrink-0 pt-1 text-rs-text-secondary transition-transform duration-300 ease-out pointer-events-none"
        :class="isSectionOpen(section.section_key) ? 'rotate-180' : ''"
        aria-hidden="true"
    >▼</span>
</div>
