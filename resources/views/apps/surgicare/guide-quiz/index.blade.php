<x-surgicare-layout pageTitle="Kelola Quiz">
    <div
        x-data="surgicareGuideQuizAdmin(@js([
            'catalog' => $catalog,
            'track' => $activeTrack,
            'defaultReviewRoute' => $defaultReviewRoute,
            'saveUrl' => route('apps.surgicare.guide-quiz.update'),
            'resetUrl' => route('apps.surgicare.guide-quiz.reset'),
        ]))"
        class="space-y-6"
        @submit.prevent
        @keydown.escape.window="handleEscapeKey()"
    >
        <x-surgicare.tabs :tabs="$tabs" :active="$activeTrack" />

        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-rs-text-primary">Daftar pertanyaan</h2>
                <button
                    type="button"
                    class="rounded-xl border border-rs-border bg-rs-surface px-4 py-2 text-sm font-semibold text-rs-text-primary hover:border-rs-emergency/40 hover:bg-red-50 hover:text-rs-emergency disabled:opacity-50"
                    :disabled="saving"
                    @click="openResetModal()"
                >
                    Reset default
                </button>
            </div>
            <x-surgicare.quiz-content.question-list />
            <p
                x-show="questions.length === 0"
                class="text-sm text-rs-text-secondary rounded-2xl border border-rs-border bg-rs-surface px-5 py-8 text-center"
            >
                Belum ada pertanyaan untuk tab ini.
            </p>
        </div>

        <section class="surgicare-glass-card surgicare-surface rounded-2xl border border-dashed border-surgicare-brand-light/50 p-5 space-y-4">
            <h2 class="font-semibold text-rs-text-primary">Tambah pertanyaan baru</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Teks pertanyaan</label>
                    <textarea rows="2" x-model="newQuestion.question_text" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Urutan tampil (opsional)</label>
                    <input
                        type="number"
                        min="1"
                        x-model.number="newQuestion.sort_order"
                        placeholder="Kosongkan = akhir daftar"
                        class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"
                    />
                </div>
            </div>
            <button
                type="button"
                class="surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold disabled:opacity-50"
                :disabled="saving"
                @click="addDraftQuestion()"
            >
                Tambah pertanyaan ke daftar
            </button>
        </section>

        <div class="flex justify-end">
            <button
                type="button"
                class="surgicare-btn-primary rounded-xl px-5 py-2.5 text-sm font-semibold disabled:opacity-50"
                :disabled="saving"
                @click="saveCatalog({ intent: 'save_all' })"
            >
                <span x-text="saving ? 'Menyimpan…' : 'Simpan semua perubahan'">Simpan semua perubahan</span>
            </button>
        </div>

        <x-surgicare.quiz-content.delete-question-modal />
        <x-surgicare.quiz-content.reset-default-modal />
    </div>
</x-surgicare-layout>
