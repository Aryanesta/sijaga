@props([
    'isFamily' => false,
])

@php
    $scField = 'w-full rounded-xl border border-rs-border px-3 py-2 text-sm focus:border-surgicare-brand-mid focus:ring-surgicare-brand-mid/40';
    $scFieldInline = 'flex-1 rounded-xl border border-rs-border px-3 py-2 text-sm focus:border-surgicare-brand-mid focus:ring-surgicare-brand-mid/40';
    $scSectionTitle = 'text-base font-bold text-rs-text-primary mb-2';
    $scTransitionEnter = 'transition ease-out duration-200 motion-reduce:transition-none';
    $scTransitionLeave = 'transition ease-in duration-150 motion-reduce:transition-none';
@endphp

<section class="surgicare-glass-card surgicare-surface rounded-xl overflow-hidden shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-rs-border px-5 py-4">
        <h2 class="font-semibold text-rs-text-primary">Pengaturan halaman</h2>
        <div class="flex flex-wrap items-center gap-3">
            <span
                x-show="!pageSettingsEditing"
                class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
                :class="page.is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                x-text="page.is_published ? 'Terbit' : 'Draft'"
            ></span>
            <button
                type="button"
                x-show="!pageSettingsEditing"
                class="text-sm font-semibold text-surgicare-brand-mid hover:underline"
                :disabled="saving"
                @click="startPageSettingsEdit()"
            >
                Edit
            </button>
        </div>
    </div>

    <div class="p-5">
        <div
            x-show="!pageSettingsEditing"
            x-cloak
            class="space-y-4"
            x-transition:enter="{{ $scTransitionEnter }}"
            x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="{{ $scTransitionLeave }}"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
        >
            <div>
                <p class="{{ $scSectionTitle }}">Judul halaman</p>
                <p class="text-sm font-semibold text-rs-text-primary" x-text="page.title || 'Judul belum diisi'"></p>
            </div>
            <div>
                <p class="{{ $scSectionTitle }}">Pengantar</p>
                <p x-show="pagePreviewIsEmpty(page.intro)" class="text-sm text-rs-text-secondary">—</p>
                <p
                    x-show="!pagePreviewIsEmpty(page.intro)"
                    class="text-sm text-rs-text-secondary whitespace-pre-wrap break-words"
                    x-text="page.intro"
                ></p>
            </div>
            <div>
                <p class="{{ $scSectionTitle }}">Disclaimer</p>
                <p x-show="pagePreviewIsEmpty(page.disclaimer)" class="text-sm text-rs-text-secondary">—</p>
                <p
                    x-show="!pagePreviewIsEmpty(page.disclaimer)"
                    class="text-sm text-rs-text-secondary whitespace-pre-wrap break-words"
                    x-text="page.disclaimer"
                ></p>
            </div>
            @if ($isFamily)
                <div class="rounded-xl border border-rs-border bg-rs-background/50 p-4 space-y-3">
                    <p class="{{ $scSectionTitle }}">Peran keluarga</p>
                    <p class="text-sm text-rs-text-secondary whitespace-pre-wrap" x-text="page.why_family_body || '—'"></p>
                    <template x-if="page.why_family_points.length > 0">
                        <ul class="list-disc space-y-1 pl-5 text-sm text-rs-text-secondary">
                            <template x-for="(point, pointIndex) in page.why_family_points" :key="'preview-family-' + pointIndex">
                                <li x-text="(point ?? '').trim() || 'Poin kosong'"></li>
                            </template>
                        </ul>
                    </template>
                </div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <p class="{{ $scSectionTitle }}">Pesan progres belum lengkap</p>
                    <p class="text-sm text-rs-text-secondary whitespace-pre-wrap" x-text="page.feedback_partial || '—'"></p>
                </div>
                <div>
                    <p class="{{ $scSectionTitle }}">Pesan checklist selesai</p>
                    <p class="text-sm text-rs-text-secondary whitespace-pre-wrap" x-text="page.feedback_complete || '—'"></p>
                </div>
            </div>
        </div>

        <div
            x-show="pageSettingsEditing && pageEditDraft !== null"
            x-cloak
            class="space-y-4"
            x-transition:enter="{{ $scTransitionEnter }}"
            x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="{{ $scTransitionLeave }}"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
        >
            <label class="inline-flex items-center gap-2 text-sm text-rs-text-secondary">
                <input type="checkbox" x-model="pageEditDraft.is_published" class="rounded border-rs-border text-surgicare-brand-mid focus:ring-surgicare-brand-mid/40" />
                Terbitkan halaman
            </label>
            <div>
                <label class="block {{ $scSectionTitle }}">Judul halaman</label>
                <input type="text" x-model="pageEditDraft.title" class="{{ $scField }}" />
            </div>
            <div>
                <label class="block {{ $scSectionTitle }}">Pengantar</label>
                <textarea rows="3" x-model="pageEditDraft.intro" class="{{ $scField }}"></textarea>
            </div>
            <div>
                <label class="block {{ $scSectionTitle }}">Disclaimer</label>
                <textarea rows="3" x-model="pageEditDraft.disclaimer" class="{{ $scField }}"></textarea>
            </div>
            @if ($isFamily)
                <div class="rounded-xl border border-rs-border bg-rs-background/50 p-4 space-y-3">
                    <p class="{{ $scSectionTitle }}">Peran keluarga</p>
                    <div>
                        <label class="block text-sm text-rs-text-secondary mb-1">Penjelasan</label>
                        <textarea rows="3" x-model="pageEditDraft.why_family_body" class="{{ $scField }}"></textarea>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-rs-text-primary mb-2">Poin penting</p>
                        <template x-for="(point, pointIndex) in pageEditDraft.why_family_points" :key="pointIndex">
                            <div class="flex gap-2 mb-2">
                                <input type="text" x-model="pageEditDraft.why_family_points[pointIndex]" class="{{ $scFieldInline }}" />
                                <button type="button" class="rounded-lg border border-rs-border px-3 text-xs font-semibold text-rs-text-secondary hover:bg-rs-background" @click="removeWhyFamilyPoint(pointIndex)">Hapus</button>
                            </div>
                        </template>
                        <button type="button" class="text-sm font-semibold text-surgicare-brand-mid hover:underline" @click="addWhyFamilyPoint()">+ Tambah poin</button>
                    </div>
                    <div>
                        <label class="block text-sm text-rs-text-secondary mb-1">Judul catatan pertanyaan</label>
                        <input type="text" x-model="pageEditDraft.question_notes_title" class="{{ $scField }}" />
                    </div>
                    <div>
                        <label class="block text-sm text-rs-text-secondary mb-1">Placeholder catatan pertanyaan</label>
                        <input type="text" x-model="pageEditDraft.question_notes_placeholder" class="{{ $scField }}" />
                    </div>
                </div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Pesan progres belum lengkap</label>
                    <textarea rows="2" x-model="pageEditDraft.feedback_partial" class="{{ $scField }}"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Pesan checklist selesai</label>
                    <textarea rows="2" x-model="pageEditDraft.feedback_complete" class="{{ $scField }}"></textarea>
                </div>
            </div>
            <div class="flex flex-wrap justify-end gap-2 pt-2">
                <button
                    type="button"
                    class="rounded-xl border border-rs-border px-4 py-2 text-sm font-semibold text-rs-text-primary hover:bg-rs-background disabled:opacity-50"
                    :disabled="saving"
                    @click="cancelPageSettingsEdit()"
                >
                    Batal
                </button>
                <button
                    type="button"
                    class="surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold !w-auto disabled:opacity-50"
                    :disabled="saving"
                    @click="savePageSettings()"
                >
                    <span x-text="saving ? 'Menyimpan…' : 'Simpan pengaturan halaman'"></span>
                </button>
            </div>
        </div>
    </div>
</section>
