import { showPatientSaveError } from './feedback';

export function surgicarePatientUnderstandingCheck(config) {
    const phaseConfig = config?.phase ?? {};
    const finalMessages = config?.finalMessages ?? {};
    const questions = phaseConfig?.questions ?? [];
    const initialResult = phaseConfig?.initial_result ?? null;
    const hasInitialResult = initialResult !== null && typeof initialResult === 'object';

    const state = {
        questions,
        canTakeQuiz: Boolean(phaseConfig?.can_take_quiz),
        phaseLabel: phaseConfig?.phase_label ?? '',
        phase: phaseConfig?.phase ?? '',
        metaLabel: phaseConfig?.meta_label ?? '',
        studiedMaterials: phaseConfig?.studied_materials ?? [],
        primaryReviewUrl: phaseConfig?.primary_review_url ?? '',
        nextStepUrl: phaseConfig?.next_step_url ?? '',
        nextStepLabel: phaseConfig?.next_step_label ?? 'Lanjut ke tahap selanjutnya',
        locked: Boolean(phaseConfig?.locked),
        lockMessage: phaseConfig?.lock_message ?? '',
        answers: {},
        finished: hasInitialResult,
        resultGood: hasInitialResult ? Boolean(initialResult.understanding_good) : false,
        score: hasInitialResult ? initialResult.score : 0,
        total: hasInitialResult ? initialResult.total : questions.length,
    };

    return {
        submitUrl: config?.submitUrl ?? '',
        finalMessages,
        phase: state,
        submitting: false,
        progressFloatingVisible: false,
        progressFloatPositionStyle: '',

        init() {
            this.syncQuizProgressUi();

            const onLayoutChange = () => {
                if (this.showFloatingQuizProgress()) {
                    this.updateProgressFloatPosition();
                }
            };
            window.addEventListener('resize', onLayoutChange, { passive: true });
            window.addEventListener('scroll', onLayoutChange, { passive: true });
            const onPageShow = (event) => {
                if (event.persisted) {
                    this.syncQuizProgressUi();
                }
            };
            window.addEventListener('pageshow', onPageShow);
            this.$cleanup(() => {
                window.removeEventListener('resize', onLayoutChange);
                window.removeEventListener('scroll', onLayoutChange);
                window.removeEventListener('pageshow', onPageShow);
            });

            this.$watch('phase.canTakeQuiz', () => this.syncQuizProgressUi());

            this.$watch('phase.finished', () => this.syncQuizProgressUi());

            this.$watch('progressFloatingVisible', (visible) => {
                if (visible) {
                    this.updateProgressFloatPosition();
                }
            });

            this.$cleanup(() => this.teardownProgressObserver());
        },

        teardownProgressObserver() {
            if (this._progressObserver) {
                this._progressObserver.disconnect();
                this._progressObserver = null;
            }

            this.progressFloatingVisible = false;
        },

        shouldShowFloatingProgress() {
            return this.phase.canTakeQuiz && !this.phase.finished;
        },

        showFloatingQuizProgress() {
            return this.shouldShowFloatingProgress() && this.progressFloatingVisible;
        },

        syncQuizProgressUi() {
            if (!this.shouldShowFloatingProgress()) {
                this.teardownProgressObserver();

                return;
            }

            this.$nextTick(() => {
                this.$nextTick(() => {
                    this.bindProgressObserver();
                    this.updateProgressFloatPosition();
                });
            });
        },

        updateProgressFloatPosition() {
            const siteHeader = document.querySelector('.surgicare-patient-header');
            const column = this.$el.closest('.max-w-2xl');
            const floatWidth = 56;
            const edgeGap = 12;
            const columnSideOffset = 28;
            let top = edgeGap;

            if (siteHeader) {
                top = siteHeader.getBoundingClientRect().bottom + edgeGap;
            }

            const styleParts = [`top: ${top}px`];

            if (column) {
                const columnRect = column.getBoundingClientRect();
                const left = columnRect.right + columnSideOffset;

                if (left + floatWidth + edgeGap < window.innerWidth - edgeGap) {
                    styleParts.push(`left: ${left}px`);
                } else {
                    styleParts.push(`right: ${edgeGap}px`);
                }
            } else {
                styleParts.push(`right: ${edgeGap}px`);
            }

            this.progressFloatPositionStyle = styleParts.join('; ');
        },

        bindProgressObserver() {
            this.teardownProgressObserver();

            if (!this.shouldShowFloatingProgress()) {
                return;
            }

            const anchor = this.$refs.progressAnchor
                ?? this.$el.querySelector('[data-quiz-progress-anchor]');

            if (!anchor) {
                return;
            }

            const observer = new IntersectionObserver(([entry]) => {
                if (!this.shouldShowFloatingProgress()) {
                    this.progressFloatingVisible = false;

                    return;
                }

                this.progressFloatingVisible = !entry.isIntersecting;
            }, { threshold: 0 });

            observer.observe(anchor);
            this._progressObserver = observer;
        },

        answeredCount() {
            return this.phase.questions.filter((question) => this.phase.answers[question.id]).length;
        },

        progressPercent() {
            if (!this.phase.questions.length) {
                return 0;
            }

            return (this.answeredCount() / this.phase.questions.length) * 100;
        },

        selectOption(questionId, option) {
            if (this.phase.finished || !this.phase.canTakeQuiz) {
                return;
            }

            this.phase.answers[questionId] = option;
        },

        isSelected(questionId, option) {
            return this.phase.answers[questionId] === option;
        },

        allAnswered() {
            return this.phase.questions.length > 0
                && this.phase.questions.every((question) => Boolean(this.phase.answers[question.id]));
        },

        async submit() {
            if (!this.phase.canTakeQuiz || this.phase.finished) {
                return;
            }

            if (!this.allAnswered()) {
                showPatientSaveError('Jawab semua pertanyaan sebelum mengirim.');

                return;
            }

            this.submitting = true;

            try {
                const response = await fetch(this.submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        phase: this.phase.phase,
                        answers: this.phase.answers,
                    }),
                });

                if (!response.ok) {
                    throw new Error('submit failed');
                }

                const data = await response.json();
                this.phase.score = data.score;
                this.phase.total = data.total;
                this.phase.resultGood = data.understanding_good;
                this.phase.finished = true;
                this.phase.canTakeQuiz = false;
                this.teardownProgressObserver();
            } catch {
                showPatientSaveError('Gagal mengirim jawaban. Silakan coba lagi.');
            } finally {
                this.submitting = false;
            }
        },
    };
}
