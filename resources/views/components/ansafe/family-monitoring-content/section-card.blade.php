@php
    $fmField = 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30';
    $fmFieldInline = 'flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30';
    $fmTopicCard = 'rounded-xl border border-slate-300 bg-slate-100 p-4';
    $fmRemoveBtn = 'text-xs font-semibold text-rs-emergency hover:underline shrink-0';
    $fmRemoveBtnSm = 'text-xs font-semibold text-rs-emergency hover:underline';
@endphp

<div
    class="ansafe-glass-card ansafe-surface relative rounded-xl overflow-hidden transition-[box-shadow,ring-color] duration-300 ease-out"
    :class="isSectionOpen(section.section_key) ? 'ring-1 ring-ansafe-brand/30' : 'hover:bg-slate-50/40'"
>
    <div
        class="relative flex w-full items-start gap-3 px-5 py-4"
        :aria-expanded="isSectionOpen(section.section_key)"
    >
        <button
            type="button"
            class="absolute inset-0 z-0 transition-colors hover:bg-slate-50/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ansafe-brand-mid/40"
            :class="isSectionOpen(section.section_key) ? 'rounded-t-xl' : 'rounded-xl'"
            :aria-label="isSectionOpen(section.section_key) ? 'Tutup materi' : 'Buka materi'"
            @click="toggleSection(section.section_key)"
        ></button>
        <div class="relative z-10 flex min-w-0 flex-1 items-start gap-3 pointer-events-none">
            <span
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-bold uppercase text-ansafe-brand-dark"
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
                class="mt-0.5 rounded border-rs-border/60 text-ansafe-brand focus:ring-ansafe-brand-mid/40"
                :checked="section.is_published"
                :disabled="saving"
                @click.prevent="requestSectionPublishToggle(section)"
            />
            <span class="leading-snug font-medium text-slate-700">Terbitkan</span>
        </label>
        <span
            class="relative z-10 shrink-0 pt-1 text-rs-text-secondary transition-transform duration-300 ease-out pointer-events-none"
            :class="isSectionOpen(section.section_key) ? 'rotate-180' : ''"
            aria-hidden="true"
        >▼</span>
    </div>

    <div
        class="ansafe-guide-section-collapse grid"
        :class="isSectionOpen(section.section_key) ? 'ansafe-guide-section-collapse--open' : ''"
    >
        <div class="overflow-hidden min-h-0">
            <div
                class="ansafe-guide-section-collapse__content px-5 pb-5 space-y-6"
                :inert="!isSectionOpen(section.section_key)"
                :aria-hidden="!isSectionOpen(section.section_key)"
            >
            <div class="border-l-4 border-ansafe-brand-dark pl-4 space-y-4">
                <h3 class="text-sm font-semibold text-slate-900">Identitas materi</h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Judul materi</label>
                        <input type="text" x-model="section.title" class="{{ $fmField }}" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Urutan tampil</label>
                        <input type="number" min="1" x-model.number="section.sort_order" @change="updateSectionSortOrder(section)" class="{{ $fmField }}" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Mengapa penting</label>
                    <textarea rows="3" x-model="section.why_important" class="{{ $fmField }}"></textarea>
                </div>
            </div>

            <div class="border-l-4 border-emerald-600 pl-4 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-sm font-semibold text-slate-900">Konten edukasi</h3>
                    <button type="button" class="text-sm font-semibold text-ansafe-brand hover:underline" @click="addTopic(section)">+ Tambah topik</button>
                </div>
                <template x-for="(topic, topicIndex) in section.topics" :key="section.section_key + '-topic-' + topicIndex">
                    <div class="{{ $fmTopicCard }}">
                        <div class="grid">
                            <div
                                x-show="!isTopicEditing(section.section_key, topicIndex)"
                                x-cloak
                                class="col-start-1 row-start-1 space-y-3"
                                x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
                                x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
                            >
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <p class="text-sm font-semibold text-rs-text-primary" x-text="topicPreviewTitle(topic)"></p>
                                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                                        <button
                                            type="button"
                                            class="text-xs font-semibold text-ansafe-brand hover:underline"
                                            :disabled="saving"
                                            @click="startTopicEdit(section, topicIndex)"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            class="{{ $fmRemoveBtnSm }}"
                                            :disabled="saving"
                                            @click="requestRemoveTopic(section, topicIndex)"
                                        >
                                            Hapus topik
                                        </button>
                                    </div>
                                </div>
                                <template x-if="topicFilledPoints(topic).length > 0">
                                    <ul class="list-disc space-y-1 pl-5 text-sm text-rs-text-secondary">
                                        <template x-for="(point, pointIndex) in topicFilledPoints(topic)" :key="section.section_key + '-preview-point-' + topicIndex + '-' + pointIndex">
                                            <li x-text="point"></li>
                                        </template>
                                    </ul>
                                </template>
                                <p x-show="topicFilledPoints(topic).length === 0" class="text-sm text-rs-text-secondary/80">Belum ada poin.</p>
                            </div>

                            <div
                                x-show="isTopicEditing(section.section_key, topicIndex) && topicEditDraft !== null"
                                x-cloak
                                class="col-start-1 row-start-1 space-y-3"
                                x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
                                x-transition:enter-start="opacity-0 translate-y-1 motion-reduce:translate-y-0"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1 motion-reduce:translate-y-0"
                            >
                                <input type="text" x-model="topicEditDraft.title" placeholder="Judul topik" class="{{ $fmField }}" />
                                <template x-for="(point, pointIndex) in topicEditDraft.points" :key="section.section_key + '-edit-point-' + topicIndex + '-' + pointIndex">
                                    <div class="flex gap-2 items-center">
                                        <input type="text" x-model="topicEditDraft.points[pointIndex]" class="{{ $fmFieldInline }}" />
                                        <button type="button" class="{{ $fmRemoveBtn }}" @click="removeTopicPointFromDraft(pointIndex)">Hapus</button>
                                    </div>
                                </template>
                                <button type="button" class="text-xs font-semibold text-ansafe-brand hover:underline" @click="addTopicPointToDraft()">+ Poin</button>
                                <div class="flex flex-wrap justify-end gap-2 pt-1">
                                    <button
                                        type="button"
                                        class="rounded-xl border border-rs-border/60 px-3 py-2 text-xs font-semibold text-rs-text-primary hover:bg-rs-background disabled:opacity-50"
                                        :disabled="saving"
                                        @click="cancelTopicEdit()"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        class="ansafe-btn-primary rounded-xl px-3 py-2 text-xs font-semibold !w-auto disabled:opacity-50"
                                        :disabled="saving"
                                        @click="saveTopicEdit(section)"
                                    >
                                        <span x-text="saving ? 'Menyimpan…' : 'Simpan topik'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="border-l-4 border-violet-600 pl-4 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-sm font-semibold text-slate-900">Konten tambahan</h3>
                    <button type="button" class="text-sm font-semibold text-ansafe-brand hover:underline" @click="addFamilyNote(section)">+ Tambah catatan</button>
                </div>
                <template x-for="(note, noteIndex) in section.family_notes" :key="noteIndex">
                    <div class="flex gap-2 items-start">
                        <textarea
                            rows="2"
                            x-model="section.family_notes[noteIndex]"
                            class="{{ $fmField }} min-h-[4.5rem]"
                        ></textarea>
                        <button type="button" class="{{ $fmRemoveBtn }} pt-2" @click="removeFamilyNote(section, noteIndex)">Hapus</button>
                    </div>
                </template>
                <p x-show="section.family_notes.length === 0" class="text-sm text-slate-500">Belum ada konten tambahan.</p>
            </div>

            <div class="border-l-4 border-amber-600 pl-4 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-sm font-semibold text-slate-900">Checklist konfirmasi</h3>
                    <button type="button" class="text-sm font-semibold text-ansafe-brand hover:underline" @click="addChecklistItem(section)">+ Tambah item checklist</button>
                </div>
                <div class="overflow-x-auto rounded-xl border border-rs-border/60" x-show="section.checklist_items.length > 0">
                    <table class="min-w-full text-sm">
                        <thead class="bg-rs-background text-rs-text-secondary">
                            <tr>
                                <th class="px-3 py-2.5 text-left font-semibold">Teks pernyataan</th>
                                <th class="px-3 py-2.5 text-left font-semibold w-24">Urutan</th>
                                <th class="px-3 py-2.5 text-center font-semibold w-20">Aktif</th>
                                <th class="px-3 py-2.5 w-16"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rs-border/60 bg-rs-surface/80">
                            <template x-for="(item, itemIndex) in section.checklist_items" :key="item.item_key">
                                <tr>
                                    <td class="px-3 py-2">
                                        <input type="text" x-model="item.item_text" class="w-full rounded-lg border border-rs-border/60 px-2 py-1.5 text-sm focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30" />
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" min="1" x-model.number="item.sort_order" class="w-full rounded-lg border border-rs-border/60 px-2 py-1.5 text-sm focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30" />
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <input type="checkbox" x-model="item.is_active" class="rounded border-rs-border/60 text-ansafe-brand focus:ring-ansafe-brand-mid/40" />
                                    </td>
                                    <td class="px-3 py-2">
                                        <button type="button" class="{{ $fmRemoveBtnSm }} whitespace-nowrap" @click="removeChecklistItem(section, itemIndex)">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-rs-border/60">
                <button type="button" class="text-sm font-semibold text-rs-emergency hover:underline" @click="requestRemoveSection(section)">
                    Hapus materi
                </button>
                <button
                    type="button"
                    class="rounded-xl border border-ansafe-brand px-4 py-2 text-sm font-semibold text-ansafe-brand-dark hover:bg-amber-50/40 disabled:opacity-50"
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
