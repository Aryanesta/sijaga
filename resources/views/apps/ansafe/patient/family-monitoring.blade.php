<x-ansafe-patient-layout>
    <div
        class="mx-auto w-full max-w-2xl space-y-6"
        x-data="ansafeFamilyMonitoringChecklist(@js([
            'saveUrl' => $checklistSaveUrl,
            'readOnly' => $checklistReadOnly,
            'initialItems' => $initialChecked,
            'allItemIds' => $allChecklistItemIds,
            'blockChecklistIds' => $blockChecklistIds,
            'feedbackPartial' => $page['feedback_partial'] ?? '',
            'feedbackComplete' => $page['feedback_complete'] ?? '',
        ]))"
    >
        <x-ansafe.patient.account-card :patient="$patient" />

        <x-ansafe.patient.portal-nav active="family-monitoring" />

        @if ($checklistReadOnly)
            <p class="text-sm rounded-xl px-4 py-3 border border-amber-200/80 bg-amber-50/90 text-rs-text-secondary" role="status">
                Checklist tidak dapat diubah saat ini (misalnya periode rawat sudah ditutup atau tidak ada admission aktif). Anda tetap dapat membaca materi.
            </p>
        @endif

        <div class="ansafe-patient-disclaimer rounded-2xl px-4 py-3" role="note">
            <p class="mb-2 text-xs font-bold text-rs-text-primary">Penting</p>
            <ol class="list-decimal space-y-2 pl-4 text-sm text-rs-text-primary">
                <li>{{ $page['intro'] }}</li>
                <li>{{ $page['disclaimer'] }}</li>
            </ol>
        </div>

        <section class="ansafe-patient-card p-5 space-y-4">
            <h2 class="text-base font-semibold text-rs-text-primary">Mengapa pencegahan jatuh penting?</h2>
            <p class="text-sm leading-relaxed text-rs-text-secondary">{{ $page['intro_why']['body'] }}</p>
            @if (count($page['intro_why']['main_steps'] ?? []) > 0)
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-2">Langkah utama</h3>
                    <ol class="list-decimal space-y-1.5 pl-5 text-sm leading-relaxed text-rs-text-primary">
                        @foreach ($page['intro_why']['main_steps'] as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </section>

        <div class="space-y-4">
            @foreach ($page['blocks'] as $block)
                <details
                    class="group ansafe-patient-card overflow-hidden"
                    @if ($loop->first) open @endif
                >
                    <summary class="cursor-pointer px-5 py-4 list-none flex items-start justify-between gap-3 min-h-11">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-bold tabular-nums text-ansafe-brand-dark">
                                {{ $loop->iteration }}
                            </span>
                            <p class="text-base font-semibold text-rs-text-primary leading-snug">{{ $block['heading'] }}</p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            @if (! empty($block['checklist']))
                                <span
                                    class="rounded-full bg-rs-background px-2.5 py-0.5 text-xs font-medium text-rs-text-secondary tabular-nums"
                                    x-text="`${blockProgress(@js($block['key'])).checked}/${blockProgress(@js($block['key'])).total}`"
                                ></span>
                            @endif
                            <svg class="h-5 w-5 shrink-0 text-rs-text-secondary transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </div>
                    </summary>

                    <div class="space-y-5 border-t border-rs-border/50 px-5 pb-5 pt-4">
                        <section>
                            <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-2">Mengapa ini penting</h3>
                            <p class="text-sm leading-relaxed text-rs-text-secondary">{{ $block['why_important'] }}</p>
                        </section>

                        <section>
                            <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-3">Informasi edukasi</h3>
                            <ul class="space-y-4">
                                @foreach ($block['topics'] as $topic)
                                    <li>
                                        <p class="text-sm font-semibold text-rs-text-primary">{{ $topic['title'] }}</p>
                                        <ul class="mt-1.5 list-disc space-y-1 pl-5 text-sm leading-relaxed text-rs-text-secondary">
                                            @foreach ($topic['points'] as $point)
                                                <li>{{ $point }}</li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </section>

                        @if (! empty($block['family_notes'] ?? []))
                            <section class="rounded-xl border border-amber-100 bg-amber-50/50 px-4 py-3">
                                <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-2">Untuk keluarga</h3>
                                <ul class="list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-rs-text-secondary">
                                    @foreach ($block['family_notes'] as $note)
                                        <li>{{ $note }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if (! empty($block['checklist']))
                            <section class="border-t border-rs-border/50 pt-5">
                                <h3 class="text-xs font-bold uppercase tracking-wide text-rs-text-secondary mb-3">Konfirmasi pemahaman</h3>
                                <ul class="space-y-2">
                                    @foreach ($block['checklist'] as $item)
                                        <li>
                                            <label class="flex min-h-11 cursor-pointer items-start gap-3 rounded-xl border border-rs-border/60 bg-white px-3 py-2.5 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ansafe-brand-mid/40">
                                                <input
                                                    type="checkbox"
                                                    class="mt-1 h-5 w-5 shrink-0 rounded border-rs-border text-ansafe-brand-mid focus:ring-ansafe-brand-mid/40"
                                                    :checked="isChecked(@js($item['id']))"
                                                    :disabled="readOnly"
                                                    @change="toggle(@js($item['id']), $event)"
                                                />
                                                <span class="text-sm leading-relaxed text-rs-text-primary">{{ $item['label'] }}</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                    </div>
                </details>
            @endforeach
        </div>

        <section class="ansafe-patient-card p-5 space-y-4">
            <h2 class="text-base font-semibold text-rs-text-primary">Kapan harus memanggil perawat?</h2>
            <p class="text-sm text-rs-text-secondary">Segera panggil perawat apabila:</p>
            <ul class="list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-rs-text-secondary">
                @foreach ($page['when_to_call_nurse']['points'] as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>
            <p class="text-sm leading-relaxed text-rs-text-secondary">{{ $page['when_to_call_nurse']['fall_paragraph'] }}</p>
            <p class="text-sm font-medium leading-relaxed text-rs-text-primary">{{ $page['when_to_call_nurse']['principle'] }}</p>
        </section>

        <p
            x-show="message"
            x-cloak
            x-text="message"
            class="rounded-xl ansafe-patient-card px-4 py-3 text-sm font-medium text-ansafe-brand-dark"
            role="status"
        ></p>

    </div>
</x-ansafe-patient-layout>
