@php
    $primaryBtnClass = 'inline-flex w-full min-h-11 items-center justify-center rounded-xl bg-surgicare-brand-mid px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-surgicare-brand-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40 disabled:opacity-60 sm:w-auto';
@endphp

<x-surgicare-patient-layout
    active-nav="understanding-check"
    :page-title="$pageTitle"
    :journey-step-key-override="$journeyStepKey"
>
    <x-surgicare.patient.page-grid
        :title="$pageTitle"
        show-journey-progress-nav
        match-dashboard-width
        :show-rail="false"
    >
        <div
            x-data="surgicarePatientUnderstandingCheck(@js([
                'phase' => $phaseData,
                'submitUrl' => $submitUrl,
                'finalMessages' => $finalMessages,
            ]))"
            class="space-y-6"
        >
            <template x-if="phase.locked">
                <div class="surgicare-patient-disclaimer rounded-2xl px-4 py-4">
                    <p class="text-sm text-rs-text-primary" x-text="phase.lockMessage"></p>
                </div>
            </template>

            <template x-if="!phase.locked">
                <div class="space-y-6">
                    <div class="surgicare-patient-disclaimer rounded-2xl px-4 py-3" role="note">
                        <p class="mb-2 text-xs font-bold text-rs-text-primary">Penting</p>
                        <p class="text-sm text-rs-text-primary">{{ $disclaimer }}</p>
                    </div>

                    <template x-if="!phase.finished && phase.canTakeQuiz">
                    <div>
                    <div class="space-y-6">
                        <div x-ref="progressAnchor" data-quiz-progress-anchor class="surgicare-patient-card p-4">
                            <div class="h-2 w-full overflow-hidden rounded-full bg-rs-background">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-surgicare-brand-light to-surgicare-brand-mid transition-all duration-300"
                                    :style="`width: ${progressPercent()}%`"
                                ></div>
                            </div>
                            <p class="mt-2 text-xs text-rs-text-primary/70" x-text="`${answeredCount()} dari ${phase.questions.length} pertanyaan terjawab`"></p>
                        </div>

                        <ol class="m-0 list-none space-y-4 p-0">
                            <template x-for="(question, index) in phase.questions" :key="question.id">
                                <li class="surgicare-patient-card p-5 shadow-sm">
                                    <p class="mb-2 text-xs font-medium text-rs-text-primary/70" x-text="`Pertanyaan ${index + 1}`"></p>
                                    <p class="font-semibold leading-relaxed text-rs-text-primary" x-text="question.prompt"></p>

                                    <ul class="mt-4 space-y-2">
                                        <template x-for="option in question.options" :key="`${question.id}-${option}`">
                                            <li>
                                                <label
                                                    class="flex cursor-pointer items-start gap-3 rounded-xl border border-surgicare-brand-light/25 bg-rs-background/40 px-4 py-3 text-sm text-rs-text-primary hover:border-surgicare-brand-light/50 has-[:checked]:border-surgicare-brand-mid has-[:checked]:bg-surgicare-brand-pale/20"
                                                >
                                                    <input
                                                        type="radio"
                                                        class="mt-0.5 shrink-0 text-surgicare-brand-mid focus:ring-surgicare-brand-mid/30"
                                                        :name="`question-${phase.phase}-${question.id}`"
                                                        :value="option"
                                                        :checked="isSelected(question.id, option)"
                                                        @change="selectOption(question.id, option)"
                                                    />
                                                    <span x-text="option"></span>
                                                </label>
                                            </li>
                                        </template>
                                    </ul>
                                </li>
                            </template>
                        </ol>

                        <button
                            type="button"
                            class="{{ $primaryBtnClass }}"
                            :disabled="submitting || !allAnswered()"
                            @click="submit()"
                        >
                            Kirim jawaban
                        </button>
                    </div>

                    <template x-if="showFloatingQuizProgress()">
                        <aside
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="translate-x-3 opacity-0"
                            x-transition:enter-end="translate-x-0 opacity-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="translate-x-0 opacity-100"
                            x-transition:leave-end="translate-x-3 opacity-0"
                            class="surgicare-quiz-progress-float pointer-events-none fixed z-20 w-14"
                            :style="progressFloatPositionStyle"
                            aria-live="polite"
                            :aria-label="`${answeredCount()} dari ${phase.questions.length} pertanyaan terjawab`"
                        >
                            <div class="pointer-events-auto flex flex-col items-center gap-2 rounded-2xl border border-rs-border/60 bg-white p-2.5 shadow-lg">
                                <p
                                    class="text-sm font-bold tabular-nums leading-none text-surgicare-brand-dark"
                                    x-text="`${answeredCount()}/${phase.questions.length}`"
                                ></p>
                                <div class="relative h-36 w-2 overflow-hidden rounded-full bg-rs-background">
                                    <div
                                        class="absolute top-0 left-0 w-full rounded-full bg-gradient-to-b from-surgicare-brand-light to-surgicare-brand-mid transition-all duration-300"
                                        :style="`height: ${progressPercent()}%`"
                                    ></div>
                                </div>
                            </div>
                        </aside>
                    </template>
                    </div>
                    </template>

                    <div x-show="phase.finished" x-cloak class="surgicare-patient-card space-y-4 p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <p
                                class="min-w-0 flex-1 text-lg font-bold leading-snug"
                                :class="phase.resultGood ? 'text-rs-success' : 'text-rs-warning'"
                                x-text="phase.resultGood ? finalMessages.good : finalMessages.needs_review"
                            ></p>
                            <span
                                class="inline-block shrink-0 rounded-full bg-surgicare-brand-pale/50 px-3 py-1 text-xs font-semibold tabular-nums text-surgicare-brand-dark"
                                x-text="`Skor ${phase.score}/${phase.total}`"
                            ></span>
                        </div>

                        <div class="flex flex-col gap-10">
                            <p class="surgicare-patient-edu-copy">{{ $finalMessages['closing'] }}</p>

                            <blockquote class="mx-auto w-full rounded-lg border border-black bg-white px-4 py-3 shadow-sm lg:w-max lg:px-10 lg:py-6">
                                <p
                                    class="text-center text-sm font-extrabold leading-relaxed text-black lg:whitespace-nowrap lg:leading-snug"
                                    x-text="`“${finalMessages.ask_nurse}”`"
                                ></p>
                            </blockquote>

                            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                                <a
                                    :href="phase.primaryReviewUrl"
                                    class="inline-flex w-full min-h-11 items-center justify-center rounded-xl border border-rs-border/60 bg-white px-5 py-3 text-sm font-semibold text-surgicare-brand-dark hover:bg-rs-background/50 sm:w-auto"
                                >
                                    Pelajari kembali
                                </a>
                                <a
                                    :href="phase.nextStepUrl"
                                    class="{{ $primaryBtnClass }}"
                                    x-text="phase.nextStepLabel"
                                ></a>
                            </div>
                        </div>
                    </div>

                    <div x-show="!phase.finished && !phase.canTakeQuiz" x-cloak class="surgicare-patient-disclaimer rounded-2xl px-4 py-4">
                        <p class="text-sm text-rs-text-primary">Belum ada hasil untuk evaluasi ini atau quiz belum tersedia pada fase Anda saat ini.</p>
                    </div>
                </div>
            </template>
        </div>
    </x-surgicare.patient.page-grid>
</x-surgicare-patient-layout>
