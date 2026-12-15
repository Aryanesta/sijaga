<x-surgicare-layout pageTitle="Kelola Checklist">
    <div
        x-data="surgicareGuideContentAdmin(@js([
            'catalog' => $catalog,
            'isFamilyGuide' => $isFamilyGuide,
            'track' => $activeTrack,
            'saveUrl' => route('apps.surgicare.guide-content.update'),
            'resetUrl' => route('apps.surgicare.guide-content.reset'),
        ]))"
        class="space-y-6"
        @submit.prevent
        @keydown.escape.window="handleEscapeKey()"
    >
        <x-surgicare.tabs :tabs="$tabs" :active="$activeTrack" />

        <x-surgicare.guide-content.page-settings-form :is-family="$isFamilyGuide" />

        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-rs-text-primary">Daftar materi</h2>
                <button
                    type="button"
                    class="rounded-xl border border-rs-border bg-rs-surface px-4 py-2 text-sm font-semibold text-rs-text-primary hover:border-rs-emergency/40 hover:bg-red-50 hover:text-rs-emergency disabled:opacity-50"
                    :disabled="saving"
                    @click="openResetModal()"
                >
                    Reset default
                </button>
            </div>
            <x-surgicare.guide-content.section-list />
            <p x-show="sections.length === 0" class="text-sm text-rs-text-secondary rounded-2xl border border-rs-border bg-rs-surface px-5 py-8 text-center">
                Belum ada materi untuk tab ini.
            </p>
        </div>

        <section class="surgicare-glass-card surgicare-surface rounded-2xl border border-dashed border-surgicare-brand-light/50 p-5 space-y-4">
            <h2 class="font-semibold text-rs-text-primary">Tambah materi baru</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Judul materi</label>
                    <input type="text" x-model="newSection.title" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Urutan tampil (opsional)</label>
                    <input
                        type="number"
                        min="1"
                        x-model.number="newSection.sort_order"
                        placeholder="Kosongkan = akhir daftar"
                        class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"
                    />
                    <p class="mt-1 text-xs text-rs-text-secondary" x-show="newSection.title.trim() !== ''">
                        Preview huruf daftar: <span class="font-mono font-semibold uppercase" x-text="previewNewSectionLetter()"></span>
                        <span class="text-rs-text-secondary"> (posisi setelah urut tampil)</span>
                    </p>
                </div>
            </div>
            <template x-if="!isFamilyGuide">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Mengapa penting (opsional)</label>
                    <textarea rows="2" x-model="newSection.why_important" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"></textarea>
                </div>
            </template>
            <button
                type="button"
                class="surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold disabled:opacity-50"
                :disabled="saving"
                @click="addDraftSection()"
            >
                Tambah materi ke daftar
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

        <x-surgicare.guide-content.delete-section-modal />
        <x-surgicare.guide-content.delete-topic-modal />
        <x-surgicare.guide-content.section-publish-modal />
        <x-surgicare.guide-content.reset-default-modal />
    </div>
</x-surgicare-layout>
