<div class="flex flex-wrap items-start justify-between gap-3 px-5 py-4 border-b border-rs-border/60">
    <div class="flex min-w-0 items-start gap-3">
        <span
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-surgicare-brand-pale/50 text-sm font-bold text-surgicare-brand-dark"
            x-text="questionNumber(index)"
        ></span>
        <div class="min-w-0">
            <p class="text-xs font-medium text-rs-text-secondary">
                Pertanyaan <span x-text="questionNumber(index)"></span>
                <span class="text-rs-text-secondary/80">• Urutan <span x-text="question.sort_order"></span></span>
            </p>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <template x-if="question.is_active">
                    <x-surgicare.status-badge label="Aktif" tone="success" />
                </template>
                <template x-if="!question.is_active">
                    <x-surgicare.status-badge label="Nonaktif" tone="warning" />
                </template>
                <span
                    class="inline-flex rounded-full bg-rs-background px-2.5 py-0.5 text-xs font-medium text-rs-text-secondary"
                    x-text="optionsLabel(question)"
                ></span>
            </div>
        </div>
    </div>
    <button
        type="button"
        x-show="!isQuestionEditing(question.question_key)"
        class="text-sm font-semibold text-surgicare-brand-mid hover:underline shrink-0"
        :disabled="saving"
        @click="startQuestionEdit(question)"
    >
        Edit
    </button>
</div>
