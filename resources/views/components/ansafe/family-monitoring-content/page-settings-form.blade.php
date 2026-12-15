@php
    $fmField = 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30';
    $fmFieldInline = 'flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30';
    $fmSubPanel = 'rounded-xl border border-slate-300 bg-slate-100 p-4 space-y-3';
    $fmExtraPanel = 'rounded-xl border border-slate-300 bg-slate-100 p-4 space-y-3';
    $fmRemoveBtn = 'shrink-0 text-xs font-semibold text-rs-text-secondary px-2 hover:text-rs-emergency';
    $fmAddLink = 'text-sm font-semibold text-ansafe-brand hover:underline';
    $fmTransitionEnter = 'transition ease-out duration-200 motion-reduce:transition-none';
    $fmTransitionLeave = 'transition ease-in duration-150 motion-reduce:transition-none';
    $fmSectionTitle = 'text-base font-bold text-black mb-2';
@endphp

<section class="ansafe-glass-card ansafe-surface rounded-xl overflow-hidden shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-rs-border/60 px-5 py-4">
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
                class="text-sm font-semibold text-ansafe-brand hover:underline"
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
                x-transition:enter="{{ $fmTransitionEnter }}"
                x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="{{ $fmTransitionLeave }}"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
            >
                <div>
                    <p class="{{ $fmSectionTitle }}">Judul halaman</p>
                    <p class="text-sm font-semibold text-rs-text-primary" x-text="page.title || 'Judul belum diisi'"></p>
                </div>

                <div>
                    <p class="{{ $fmSectionTitle }}">Pengantar</p>
                    <p x-show="pagePreviewIsEmpty(page.intro)" class="text-sm text-rs-text-secondary">—</p>
                    <p
                        x-show="!pagePreviewIsEmpty(page.intro)"
                        class="text-sm text-rs-text-secondary whitespace-pre-wrap break-words"
                        x-text="page.intro"
                    ></p>
                </div>

                <div>
                    <p class="{{ $fmSectionTitle }}">Disclaimer</p>
                    <p x-show="pagePreviewIsEmpty(page.disclaimer)" class="text-sm text-rs-text-secondary">—</p>
                    <p
                        x-show="!pagePreviewIsEmpty(page.disclaimer)"
                        class="text-sm text-rs-text-secondary whitespace-pre-wrap break-words"
                        x-text="page.disclaimer"
                    ></p>
                </div>

                <div class="{{ $fmSubPanel }}">
                    <p class="{{ $fmSectionTitle }}">Pengantar — mengapa monitoring penting</p>
                    <p class="text-sm text-rs-text-secondary whitespace-pre-wrap" x-text="truncatePreview(page.intro_why_body) || '—'"></p>
                    <template x-if="page.intro_why_main_steps.length > 0">
                        <ol class="list-decimal space-y-1 pl-5 text-sm text-rs-text-secondary">
                            <template x-for="(step, stepIndex) in page.intro_why_main_steps" :key="'preview-intro-' + stepIndex">
                                <li x-text="(step ?? '').trim() || 'Poin kosong'"></li>
                            </template>
                        </ol>
                    </template>
                    <p x-show="page.intro_why_main_steps.length === 0" class="text-sm text-rs-text-secondary/80">Belum ada poin.</p>
                </div>

                <div class="{{ $fmSubPanel }}">
                    <p class="{{ $fmSectionTitle }}">Kapan memanggil perawat</p>
                    <template x-if="page.when_to_call_points.length > 0">
                        <ul class="list-disc space-y-1 pl-5 text-sm text-rs-text-secondary">
                            <template x-for="(point, pointIndex) in page.when_to_call_points" :key="'preview-when-' + pointIndex">
                                <li x-text="(point ?? '').trim() || 'Poin kosong'"></li>
                            </template>
                        </ul>
                    </template>
                    <p x-show="page.when_to_call_points.length === 0" class="text-sm text-slate-500">Belum ada poin.</p>
                </div>

                <div class="{{ $fmExtraPanel }}">
                    <p class="{{ $fmSectionTitle }}">Konten tambahan</p>
                    <p class="text-sm text-slate-600 whitespace-pre-wrap" x-show="(page.when_to_call_fall_paragraph ?? '').trim() !== ''" x-text="page.when_to_call_fall_paragraph"></p>
                    <p class="text-sm text-slate-600 whitespace-pre-wrap" x-show="(page.when_to_call_principle ?? '').trim() !== ''" x-text="page.when_to_call_principle"></p>
                    <p
                        x-show="(page.when_to_call_fall_paragraph ?? '').trim() === '' && (page.when_to_call_principle ?? '').trim() === ''"
                        class="text-sm text-slate-500"
                    >Belum ada konten tambahan.</p>
                </div>
            </div>

            <div
                x-show="pageSettingsEditing && pageEditDraft !== null"
                x-cloak
                class="space-y-4"
                x-transition:enter="{{ $fmTransitionEnter }}"
                x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="{{ $fmTransitionLeave }}"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
            >
                <label class="inline-flex items-center gap-2 text-sm text-rs-text-secondary">
                    <input type="checkbox" x-model="pageEditDraft.is_published" class="rounded border-rs-border/60 text-ansafe-brand focus:ring-ansafe-brand-mid/40" />
                    Terbitkan halaman
                </label>

                <div>
                    <label class="block {{ $fmSectionTitle }}">Judul halaman</label>
                    <input type="text" x-model="pageEditDraft.title" class="{{ $fmField }}" />
                </div>

                <div>
                    <label class="block {{ $fmSectionTitle }}">Pengantar</label>
                    <textarea rows="3" x-model="pageEditDraft.intro" class="{{ $fmField }}"></textarea>
                </div>

                <div>
                    <label class="block {{ $fmSectionTitle }}">Disclaimer</label>
                    <textarea rows="3" x-model="pageEditDraft.disclaimer" class="{{ $fmField }}"></textarea>
                </div>

                <div class="{{ $fmSubPanel }}">
                    <p class="{{ $fmSectionTitle }}">Pengantar — mengapa monitoring penting</p>
                    <div>
                        <label class="block text-sm text-rs-text-secondary mb-1">Penjelasan</label>
                        <textarea rows="3" x-model="pageEditDraft.intro_why_body" class="{{ $fmField }}"></textarea>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-rs-text-primary mb-2">Poin / langkah utama</p>
                        <template x-for="(step, stepIndex) in pageEditDraft.intro_why_main_steps" :key="'intro-why-' + stepIndex">
                            <div class="flex gap-2 mb-2 items-center">
                                <span class="shrink-0 w-6 text-center text-xs font-semibold text-rs-text-secondary tabular-nums" x-text="stepIndex + 1"></span>
                                <input type="text" x-model="pageEditDraft.intro_why_main_steps[stepIndex]" class="{{ $fmFieldInline }}" />
                                <button type="button" class="{{ $fmRemoveBtn }}" @click="removeIntroWhyStep(stepIndex)">Hapus</button>
                            </div>
                        </template>
                        <button type="button" class="{{ $fmAddLink }}" @click="addIntroWhyStep()">+ Tambah poin</button>
                    </div>
                </div>

                <div class="{{ $fmSubPanel }}">
                    <p class="{{ $fmSectionTitle }}">Kapan memanggil perawat</p>
                    <template x-for="(point, pointIndex) in pageEditDraft.when_to_call_points" :key="'when-call-' + pointIndex">
                        <div class="flex gap-2 items-center mb-2">
                            <input type="text" x-model="pageEditDraft.when_to_call_points[pointIndex]" class="{{ $fmFieldInline }}" />
                            <button type="button" class="{{ $fmRemoveBtn }}" @click="removeWhenToCallPoint(pointIndex)">Hapus</button>
                        </div>
                    </template>
                    <button type="button" class="{{ $fmAddLink }}" @click="addWhenToCallPoint()">+ Tambah poin</button>
                </div>

                <div class="{{ $fmExtraPanel }}">
                    <p class="{{ $fmSectionTitle }}">Konten tambahan</p>
                    <div>
                        <label class="block text-sm text-slate-600 mb-1">Panduan bila pasien terjatuh</label>
                        <textarea rows="3" x-model="pageEditDraft.when_to_call_fall_paragraph" class="{{ $fmField }}"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-600 mb-1">Prinsip singkat</label>
                        <textarea rows="2" x-model="pageEditDraft.when_to_call_principle" class="{{ $fmField }}"></textarea>
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-2 pt-2">
                    <button
                        type="button"
                        class="rounded-xl border border-rs-border/60 px-4 py-2 text-sm font-semibold text-rs-text-primary hover:bg-rs-background disabled:opacity-50"
                        :disabled="saving"
                        @click="cancelPageSettingsEdit()"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        class="ansafe-btn-primary rounded-xl px-4 py-2 text-sm font-semibold !w-auto disabled:opacity-50"
                        :disabled="saving"
                        @click="savePageSettings()"
                    >
                        <span x-text="saving ? 'Menyimpan…' : 'Simpan pengaturan halaman'"></span>
                    </button>
                </div>
            </div>
    </div>
</section>
