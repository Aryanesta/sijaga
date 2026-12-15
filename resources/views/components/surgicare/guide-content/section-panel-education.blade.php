@php
    $scField = 'w-full rounded-xl border border-rs-border px-3 py-2 text-sm focus:border-surgicare-brand-mid focus:ring-surgicare-brand-mid/40';
    $scFieldInline = 'flex-1 rounded-xl border border-rs-border px-3 py-2 text-sm focus:border-surgicare-brand-mid focus:ring-surgicare-brand-mid/40';
    $scTopicCard = 'rounded-xl border border-rs-border bg-rs-background/40 p-4';
@endphp

<div class="border-l-4 border-rs-success/60 pl-4 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-sm font-semibold text-rs-text-primary">2. Konten edukasi</h3>
        <button type="button" class="text-sm font-semibold text-surgicare-brand-mid hover:text-surgicare-brand-dark hover:underline" @click="addTopic(section)">
            + Tambah topik
        </button>
    </div>

    <template x-for="(topic, topicIndex) in section.topics" :key="section.section_key + '-topic-' + topicIndex">
        <div class="{{ $scTopicCard }}">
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
                                class="text-xs font-semibold text-surgicare-brand-mid hover:underline"
                                :disabled="saving"
                                @click="startTopicEdit(section, topicIndex)"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                class="text-xs font-semibold text-rs-emergency hover:underline"
                                :disabled="saving"
                                @click="requestRemoveTopic(section, topicIndex)"
                            >
                                Hapus topik
                            </button>
                        </div>
                    </div>
                    <p
                        x-show="(topic.body ?? '').trim() !== ''"
                        class="text-sm text-rs-text-secondary whitespace-pre-wrap"
                        x-text="topic.body"
                    ></p>
                    <template x-if="topicFilledPoints(topic).length > 0">
                        <ul class="list-disc space-y-1 pl-5 text-sm text-rs-text-secondary">
                            <template x-for="(point, pointIndex) in topicFilledPoints(topic)" :key="section.section_key + '-preview-point-' + topicIndex + '-' + pointIndex">
                                <li x-text="point"></li>
                            </template>
                        </ul>
                    </template>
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
                    <input type="text" x-model="topicEditDraft.title" placeholder="Judul topik" class="{{ $scField }}" />
                    <textarea rows="3" x-model="topicEditDraft.body" placeholder="Isi penjelasan" class="{{ $scField }}"></textarea>
                    <template x-for="(point, pointIndex) in topicEditDraft.points" :key="section.section_key + '-edit-point-' + topicIndex + '-' + pointIndex">
                        <div class="flex gap-2 items-center">
                            <input type="text" x-model="topicEditDraft.points[pointIndex]" class="{{ $scFieldInline }}" />
                            <button type="button" class="text-xs text-rs-text-secondary shrink-0 hover:text-rs-emergency" @click="removeTopicPointFromDraft(pointIndex)">Hapus</button>
                        </div>
                    </template>
                    <button type="button" class="text-xs font-semibold text-surgicare-brand-mid hover:underline" @click="addTopicPointToDraft()">+ Poin</button>
                    <div class="flex flex-wrap justify-end gap-2 pt-1">
                        <button
                            type="button"
                            class="rounded-xl border border-rs-border px-3 py-2 text-xs font-semibold text-rs-text-primary hover:bg-rs-background disabled:opacity-50"
                            :disabled="saving"
                            @click="cancelTopicEdit()"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            class="surgicare-btn-primary rounded-xl px-3 py-2 text-xs font-semibold !w-auto disabled:opacity-50"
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

    <p x-show="section.topics.length === 0" class="text-sm text-rs-text-secondary rounded-xl border border-dashed border-rs-border px-4 py-3">
        Belum ada topik. Anda tetap bisa menambahkan checklist konfirmasi, atau membiarkan materi hanya sebagai pengantar.
    </p>

    <template x-if="isFamilyGuide">
        <div class="pt-2 border-t border-rs-border">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h4 class="text-sm font-semibold text-rs-text-primary">Pembatasan / risiko</h4>
                <button type="button" class="text-sm font-semibold text-surgicare-brand-mid hover:text-surgicare-brand-dark hover:underline" @click="addRestriction(section)">
                    + Tambah baris
                </button>
            </div>
            <template x-for="(restriction, restrictionIndex) in section.restrictions" :key="restrictionIndex">
                <div class="grid gap-2 md:grid-cols-2 mb-2">
                    <input type="text" x-model="restriction.action" placeholder="Tindakan" class="rounded-xl border border-rs-border px-3 py-2 text-sm" />
                    <div class="flex gap-2">
                        <input type="text" x-model="restriction.risk" placeholder="Risiko" class="flex-1 rounded-xl border border-rs-border px-3 py-2 text-sm" />
                        <button type="button" class="text-xs text-rs-text-secondary px-2 shrink-0" @click="removeRestriction(section, restrictionIndex)">Hapus</button>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>
