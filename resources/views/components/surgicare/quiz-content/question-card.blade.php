<div class="surgicare-glass-card surgicare-surface rounded-xl overflow-hidden shadow-sm transition-[box-shadow,ring-color] duration-300 ease-out">
    <x-surgicare.quiz-content.question-header />

    <div class="px-5 py-5">
        <div class="grid">
            <div
                x-show="!isQuestionEditing(question.question_key)"
                x-cloak
                class="col-start-1 row-start-1 space-y-4"
                x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
                x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
            >
                <p class="text-sm font-semibold text-rs-text-primary whitespace-pre-wrap break-words" x-text="questionPreviewBody(question)"></p>
                <ul class="space-y-1.5 text-sm text-rs-text-secondary">
                    <template x-for="(option, optionIndex) in question.options" :key="`${question.question_key}-preview-opt-${optionIndex}`">
                        <li
                            class="flex items-start justify-between gap-3 rounded-lg border border-rs-border/60 bg-rs-background/40 px-3 py-2"
                            :class="option.is_correct ? 'border-surgicare-brand-mid/40 bg-surgicare-brand-pale/20' : ''"
                        >
                            <span x-text="(option.option_text ?? '').trim() || 'Pilihan kosong'"></span>
                            <span x-show="option.is_correct" class="text-xs font-semibold uppercase text-surgicare-brand-dark shrink-0">Benar</span>
                        </li>
                    </template>
                </ul>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-rs-border">
                    <button type="button" class="text-sm font-semibold text-rs-emergency hover:underline" @click="requestRemoveQuestion(question)">
                        Hapus pertanyaan
                    </button>
                </div>
            </div>

            <div
                x-show="isQuestionEditing(question.question_key) && questionEditDraft !== null"
                x-cloak
                class="col-start-1 row-start-1 space-y-6"
                x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
                x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
            >
                <x-surgicare.quiz-content.question-edit-panel />

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-rs-border">
                    <button type="button" class="text-sm font-semibold text-rs-emergency hover:underline" @click="requestRemoveQuestion(question)">
                        Hapus pertanyaan
                    </button>
                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            class="rounded-xl border border-rs-border px-4 py-2 text-sm font-semibold text-rs-text-primary hover:bg-rs-background disabled:opacity-50"
                            :disabled="saving"
                            @click="cancelQuestionEdit()"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            class="surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold !w-auto disabled:opacity-50"
                            :disabled="saving"
                            @click="saveQuestionEdit(question)"
                        >
                            <span x-text="saving ? 'Menyimpan…' : 'Simpan pertanyaan'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
