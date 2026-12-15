<div class="space-y-6">
    <div class="space-y-4">
        <h4 class="text-sm font-semibold text-rs-text-primary">Identitas pertanyaan</h4>
        <div class="grid gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Teks pertanyaan</label>
                <textarea rows="3" x-model="questionEditDraft.question_text" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Urutan tampil</label>
                <input
                    type="number"
                    min="1"
                    x-model.number="questionEditDraft.sort_order"
                    @change="updateQuestionSortOrder(questionEditDraft)"
                    class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"
                />
            </div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-rs-text-primary">
            <input type="checkbox" x-model="questionEditDraft.is_active" class="rounded border-rs-border text-surgicare-brand-mid focus:ring-surgicare-brand-mid/40" />
            Tampilkan pertanyaan ini di portal pasien (aktif)
        </label>
    </div>

    <div class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h4 class="text-sm font-semibold text-rs-text-primary">Pilihan jawaban</h4>
            <button type="button" class="text-sm font-semibold text-surgicare-brand-mid hover:text-surgicare-brand-dark" @click="addOption(questionEditDraft)">
                + Tambah pilihan
            </button>
        </div>
        <div class="space-y-2">
            <template x-for="(option, optionIndex) in questionEditDraft.options" :key="`edit-${questionEditDraft.question_key}-opt-${optionIndex}`">
                <div class="flex flex-wrap items-start gap-3 rounded-xl border border-rs-border bg-rs-background/40 px-3 py-3">
                    <label class="flex shrink-0 items-center gap-2 pt-2 text-sm">
                        <input
                            type="radio"
                            :name="`correct-edit-${questionEditDraft.question_key}`"
                            :checked="option.is_correct"
                            @change="setCorrectOption(questionEditDraft, optionIndex)"
                            class="border-rs-border text-surgicare-brand-mid focus:ring-surgicare-brand-mid/40"
                        />
                        <span class="text-xs font-semibold uppercase tracking-wide text-rs-text-secondary">Benar</span>
                    </label>
                    <div class="min-w-0 flex-1">
                        <input type="text" x-model="option.option_text" placeholder="Teks pilihan jawaban" class="w-full rounded-lg border border-rs-border px-3 py-2 text-sm" />
                    </div>
                    <button
                        type="button"
                        class="shrink-0 text-xs font-medium text-rs-text-secondary hover:text-red-600 disabled:opacity-40"
                        :disabled="questionEditDraft.options.length <= 2"
                        @click="removeOption(questionEditDraft, optionIndex)"
                    >
                        Hapus
                    </button>
                </div>
            </template>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Umpan balik benar</label>
            <textarea rows="2" x-model="questionEditDraft.feedback_correct" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Umpan balik salah</label>
            <textarea rows="2" x-model="questionEditDraft.feedback_incorrect" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"></textarea>
        </div>
    </div>
</div>
