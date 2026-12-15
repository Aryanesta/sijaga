@php
    $trackItems = $progress['checklists'][$track] ?? [];
    $masterIds = $masterChecklistKeys;
    $blockChecklistIds = [];

    foreach ($page['blocks'] as $block) {
        $blockChecklistIds[$block['key']] = array_column($block['checklist'], 'id');
    }

    $primaryBtnClass = 'inline-flex w-full min-h-11 items-center justify-center rounded-xl bg-surgicare-brand-mid px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-surgicare-brand-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40 disabled:opacity-60 sm:w-auto';
    $secondaryBtnClass = 'inline-flex w-full min-h-11 items-center justify-center rounded-xl border border-rs-border/60 bg-white px-5 py-3 text-sm font-semibold text-surgicare-brand-dark transition hover:bg-rs-background/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40 sm:w-auto';
@endphp

<x-surgicare-patient-layout active-nav="family" :page-title="$page['title']">
    <x-surgicare.patient.page-grid
        :title="$page['title']"
        match-dashboard-width
        :show-rail="false"
    >
        @if ($checklistReadOnly ?? false)
            <x-surgicare.patient.portal-read-only-notice />
        @endif

        <div class="surgicare-patient-disclaimer rounded-2xl px-4 py-3" role="note">
            <p class="mb-2 text-xs font-bold text-rs-text-primary">Penting</p>
            <ol class="list-decimal space-y-2 pl-4 text-sm text-rs-text-primary">
                <li>{{ $page['intro'] }}</li>
                <li>{{ $page['disclaimer'] }}</li>
            </ol>
        </div>

        <section class="surgicare-patient-card px-5 py-4 shadow-sm">
            <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-rs-text-secondary">
                Mengapa peran keluarga penting
            </h3>
            <ul class="mb-3 list-disc space-y-1.5 pl-5 surgicare-patient-edu-copy">
                @foreach ($page['why_family_role']['points'] as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>
            <p class="surgicare-patient-edu-copy">{{ $page['why_family_role']['body'] }}</p>
        </section>

        <div
            x-data="surgicarePatientEducationChecklist(@js([
                'track' => $track,
                'saveUrl' => $checklistSaveUrl,
                'finalizeUrl' => $checklistFinalizeUrl,
                'initialItems' => $trackItems,
                'masterIds' => $masterIds,
                'blockChecklistIds' => $blockChecklistIds,
                'feedbackPartial' => $page['feedback_partial'],
                'feedbackComplete' => $page['feedback_complete'],
                'checklistLocked' => $checklistLocked ?? false,
                'checklistReadOnly' => $checklistReadOnly ?? false,
                'lockedMessage' => 'Checklist telah tersimpan. Hubungi perawat jika perlu perubahan.',
            ]))"
            class="space-y-6"
        >
            @foreach ($page['blocks'] as $block)
                <details
                    class="group surgicare-patient-card overflow-hidden shadow-sm"
                    @if ($loop->first) open @endif
                >
                    <summary class="cursor-pointer px-5 py-4 list-none flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-surgicare-brand-pale/50 text-sm font-bold tabular-nums text-surgicare-brand-dark">
                                {{ $loop->iteration }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-base font-bold text-rs-text-primary">{{ $block['heading'] }}</p>
                            </div>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            @if (! empty($block['checklist']))
                                <span
                                    class="rounded-full bg-rs-background px-2.5 py-0.5 text-xs font-medium text-rs-text-secondary"
                                    x-text="`${blockProgress('{{ $block['key'] }}').checked}/${blockProgress('{{ $block['key'] }}').total}`"
                                ></span>
                            @endif
                            <svg class="h-5 w-5 shrink-0 text-rs-text-secondary transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </div>
                    </summary>

                    <div class="space-y-5 border-t border-surgicare-brand-light/25 px-5 pb-5 pt-4">
                        @if (! empty($block['why_important'] ?? null))
                            <section>
                                <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-2">
                                    Mengapa ini penting
                                </h3>
                                <p class="surgicare-patient-edu-copy">{{ $block['why_important'] }}</p>
                            </section>
                        @endif

                        <section>
                            <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-3">
                                Informasi edukasi
                            </h3>
                            @if ($block['key'] === 'batasan' && ! empty($block['restrictions'] ?? []))
                                <x-surgicare.patient.guide-restrictions-list :items="$block['restrictions']" />
                            @else
                                <x-surgicare.patient.education-topic-list :topics="$block['topics'] ?? []" />
                            @endif
                        </section>

                        @if (! empty($block['checklist']))
                            <section class="border-t border-rs-border pt-5">
                                <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-3">
                                    Konfirmasi pemahaman
                                </h3>
                                <ul class="space-y-2">
                                    @foreach ($block['checklist'] as $item)
                                        <x-surgicare.patient.checklist-item :item-id="$item['id']" :label="$item['label']" />
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                    </div>
                </details>
            @endforeach

            <p
                x-show="message"
                x-cloak
                x-text="message"
                class="rounded-xl surgicare-patient-card px-4 py-3 text-sm font-medium text-surgicare-brand-dark"
            ></p>

            <div x-show="canFinalize()" x-cloak class="flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    class="{{ $primaryBtnClass }}"
                    :disabled="finalizing || saving"
                    @click="submitChecklist()"
                >
                    <span x-show="!finalizing">Simpan checklist</span>
                    <span x-show="finalizing" x-cloak>Menyimpan…</span>
                </button>
            </div>

            <div
                x-show="locked"
                x-cloak
                class="surgicare-patient-card space-y-3 border border-rs-success/40 p-5"
            >
                <h3 class="font-bold text-surgicare-brand-dark">Checklist keluarga selesai</h3>
                <p class="surgicare-patient-edu-copy">
                    Terima kasih telah melengkapi checklist. Sampaikan catatan pertanyaan Anda kepada perawat saat bertemu di rumah sakit bila ada yang ingin diklarifikasi.
                </p>
            </div>

            <div
                class="surgicare-patient-card space-y-4 p-5 shadow-sm"
                x-data="surgicareFamilyQuestionNotes(@js([
                    'saveUrl' => $familyQuestionNotesSaveUrl,
                    'readOnly' => $checklistReadOnly ?? false,
                    'initialNotes' => $progress['family_question_notes'] ?? '',
                ]))"
            >
                <div>
                    <h3 class="font-semibold text-rs-text-primary">{{ $page['question_notes_title'] }}</h3>
                    <p class="mt-1 text-xs text-rs-text-primary/70">
                        Catatan pribadi untuk disampaikan saat bertemu perawat — bukan layanan konsultasi langsung.
                    </p>
                </div>

                @if (! empty($page['question_templates']))
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-2">Contoh pertanyaan</p>
                        <ul class="flex flex-wrap gap-2">
                            @foreach ($page['question_templates'] as $template)
                                <li>
                                    <button
                                        type="button"
                                        class="rounded-full border border-rs-border bg-rs-background px-3 py-1 text-xs text-rs-text-secondary hover:border-surgicare-brand-mid/50 hover:text-surgicare-brand-dark disabled:cursor-not-allowed disabled:opacity-60"
                                        :disabled="readOnly"
                                        @click="appendTemplate(@js($template))"
                                    >
                                        {{ $template }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <textarea
                    rows="5"
                    class="w-full rounded-xl border-rs-border text-sm text-rs-text-primary focus:border-surgicare-brand-mid focus:ring-surgicare-brand-mid/40 disabled:cursor-not-allowed disabled:bg-rs-background/80"
                    :placeholder="@js($page['question_notes_placeholder'])"
                    :disabled="readOnly"
                    x-model="notes"
                ></textarea>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        class="{{ $primaryBtnClass }}"
                        :disabled="saving || readOnly"
                        @click="save()"
                    >
                        <span x-show="!saving">Simpan catatan</span>
                        <span x-show="saving" x-cloak>Menyimpan…</span>
                    </button>
                    <a
                        href="{{ route('apps.surgicare.patient.index') }}"
                        class="{{ $secondaryBtnClass }}"
                    >
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </x-surgicare.patient.page-grid>
</x-surgicare-patient-layout>
