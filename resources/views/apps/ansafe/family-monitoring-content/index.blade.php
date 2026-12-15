@php
    $fmField = 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30';
@endphp

<x-ansafe-layout pageTitle="Kelola Materi Keluarga">
    <div
        x-data="ansafeFamilyMonitoringContentAdmin(@js([
            'catalog' => $catalog,
            'saveUrl' => route('apps.ansafe.family-monitoring-content.update'),
            'resetUrl' => route('apps.ansafe.family-monitoring-content.reset'),
        ]))"
        class="space-y-6 fm-content-admin"
        @submit.prevent
        @keydown.escape.window="handleEscapeKey()"
    >
        <x-ansafe.family-monitoring-content.page-settings-form />

        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-rs-text-primary">Daftar materi</h2>
                <button
                    type="button"
                    class="ansafe-btn-outline rounded-xl px-4 py-2 text-sm font-semibold disabled:opacity-50 hover:border-rs-emergency/40 hover:bg-red-50 hover:text-rs-emergency"
                    :disabled="saving"
                    @click="openResetModal()"
                >
                    Reset default
                </button>
            </div>
            <x-ansafe.family-monitoring-content.section-list />
            <p
                x-show="sections.length === 0"
                class="text-sm text-rs-text-secondary rounded-2xl border border-rs-border bg-rs-surface px-5 py-8 text-center ansafe-glass-card ansafe-surface"
            >
                Belum ada materi. Tambahkan materi baru di bawah.
            </p>
        </div>

        <section class="ansafe-glass-card ansafe-surface rounded-2xl border border-dashed border-ansafe-brand-light/50 p-5 space-y-4">
            <h2 class="font-semibold text-rs-text-primary">Tambah materi baru</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Judul materi</label>
                    <input type="text" x-model="newSection.title" class="{{ $fmField }}" />
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Urutan tampil (opsional)</label>
                    <input
                        type="number"
                        min="1"
                        x-model.number="newSection.sort_order"
                        placeholder="Kosongkan = akhir daftar"
                        class="{{ $fmField }}"
                    />
                    <p class="mt-1 text-xs text-rs-text-secondary" x-show="newSection.title.trim() !== ''">
                        Preview huruf daftar: <span class="font-mono font-semibold uppercase" x-text="previewNewSectionLetter()"></span>
                    </p>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Mengapa penting (opsional)</label>
                <textarea rows="2" x-model="newSection.why_important" class="{{ $fmField }}"></textarea>
            </div>
            <button
                type="button"
                class="ansafe-btn-primary rounded-xl px-4 py-2 text-sm font-semibold disabled:opacity-50"
                :disabled="saving"
                @click="addDraftSection()"
            >
                Tambah materi ke daftar
            </button>
        </section>

        <div class="flex justify-end">
            <button
                type="button"
                class="ansafe-btn-primary rounded-xl px-5 py-2.5 text-sm font-semibold disabled:opacity-50"
                :disabled="saving"
                @click="saveCatalog({ intent: 'save_all' })"
            >
                <span x-text="saving ? 'Menyimpan…' : 'Simpan semua perubahan'">Simpan semua perubahan</span>
            </button>
        </div>

        <x-ansafe.family-monitoring-content.delete-section-modal />
        <x-ansafe.family-monitoring-content.delete-topic-modal />
        <x-ansafe.family-monitoring-content.section-publish-modal />
        <x-ansafe.family-monitoring-content.reset-default-modal />
    </div>
</x-ansafe-layout>
