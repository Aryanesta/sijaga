import {
    confirmDestructive,
    parseValidationErrors,
    showSaveError,
    showSaveSuccess,
} from './admin/feedback';
import {
    compareBySortOrder,
    insertItemAtOrder,
    moveItemToOrder,
    renumberSortOrders,
} from './sort-order-list';

function normalizeQuestionsList(questions) {
    const normalized = questions.map(normalizeQuestion);
    const sorted = [...normalized].sort(compareBySortOrder);
    renumberSortOrders(sorted);

    return sorted;
}

export function surgicareGuideQuizAdmin(config) {
    return {
        track: config.track ?? 'pre_op',
        defaultReviewRoute: config.defaultReviewRoute ?? '',
        saveUrl: config.saveUrl ?? '',
        resetUrl: config.resetUrl ?? '',
        saveDisabled: false,
        saving: false,
        resetModalOpen: false,
        questions: normalizeQuestionsList(config.catalog?.questions ?? []),
        openQuestionKey: null,
        editingQuestionKey: null,
        questionEditDraft: null,
        questionEditSnapshot: '',
        deleteQuestionModalOpen: false,
        questionPendingDelete: null,
        newQuestion: {
            question_text: '',
            sort_order: null,
        },

        get sortedQuestions() {
            return [...this.questions].sort(compareBySortOrder);
        },

        init() {
            this.openQuestionKey = this.sortedQuestions[0]?.question_key ?? null;
        },

        handleEscapeKey() {
            if (this.resetModalOpen) {
                this.cancelResetToDefault();

                return;
            }

            if (this.deleteQuestionModalOpen) {
                this.cancelRemoveQuestion();

                return;
            }

            if (this.editingQuestionKey) {
                this.cancelQuestionEdit();
            }
        },

        setFlash(message, tone = 'info') {
            if (tone === 'error') {
                showSaveError(message);

                return;
            }

            showSaveSuccess({ title: message });
        },

        requestRemoveQuestion(question) {
            this.questionPendingDelete = question;
            this.deleteQuestionModalOpen = true;
        },

        cancelRemoveQuestion() {
            this.deleteQuestionModalOpen = false;
            this.questionPendingDelete = null;
        },

        removeQuestionFromList(questionKey) {
            const remaining = this.questions.filter((row) => row.question_key !== questionKey);
            renumberSortOrders(remaining.sort(compareBySortOrder));
            this.questions = remaining;

            if (this.openQuestionKey === questionKey) {
                this.openQuestionKey = this.sortedQuestions[0]?.question_key ?? null;
            }
        },

        async confirmRemoveQuestion() {
            const question = this.questionPendingDelete;

            if (!question || this.saving) {
                return;
            }

            const snapshot = JSON.parse(JSON.stringify(this.questions));
            const key = question.question_key;

            this.cancelRemoveQuestion();
            this.removeQuestionFromList(key);

            const saved = await this.saveCatalog({ intent: 'delete_question' });

            if (!saved) {
                this.questions = normalizeQuestionsList(snapshot);
                const openStillExists = this.questions.some((row) => row.question_key === this.openQuestionKey);

                if (!openStillExists) {
                    this.openQuestionKey = this.sortedQuestions[0]?.question_key ?? null;
                }
            }
        },

        toggleQuestion(key) {
            this.openQuestionKey = this.openQuestionKey === key ? null : key;
        },

        isQuestionOpen(key) {
            return this.openQuestionKey === key;
        },

        isQuestionEditing(questionKey) {
            return this.editingQuestionKey === questionKey;
        },

        startQuestionEdit(question) {
            const key = question.question_key;

            if (this.editingQuestionKey === key) {
                return;
            }

            if (this.editingQuestionKey) {
                this.cancelQuestionEdit();
            }

            this.editingQuestionKey = key;
            this.questionEditDraft = JSON.parse(JSON.stringify(question));
            this.questionEditSnapshot = JSON.stringify(this.questionEditDraft);
        },

        cancelQuestionEdit() {
            if (!this.editingQuestionKey) {
                return;
            }

            const question = this.questions.find((row) => row.question_key === this.editingQuestionKey);

            if (question && this.questionEditSnapshot) {
                const restored = JSON.parse(this.questionEditSnapshot);
                Object.assign(question, normalizeQuestion(restored));
            }

            this.editingQuestionKey = null;
            this.questionEditDraft = null;
            this.questionEditSnapshot = '';
        },

        async saveQuestionEdit(question) {
            if (!this.editingQuestionKey || this.questionEditDraft === null) {
                return;
            }

            if (question.question_key !== this.editingQuestionKey) {
                return;
            }

            const snapshot = JSON.parse(JSON.stringify(question));
            Object.assign(question, normalizeQuestion(this.questionEditDraft));

            const saved = await this.saveCatalog({ intent: 'update_question' });

            if (saved) {
                this.editingQuestionKey = null;
                this.questionEditDraft = null;
                this.questionEditSnapshot = '';
            } else {
                Object.assign(question, snapshot);
            }
        },

        questionPreviewBody(question) {
            const text = (question.question_text ?? '').trim();

            return text === '' ? 'Pertanyaan belum diisi' : text;
        },

        correctOptionPreview(question) {
            const correct = (question.options ?? []).find((option) => option.is_correct);

            if (!correct || !(correct.option_text ?? '').trim()) {
                return 'Jawaban benar belum ditetapkan';
            }

            return correct.option_text.trim();
        },

        openResetModal() {
            this.resetModalOpen = true;
        },

        cancelResetToDefault() {
            this.resetModalOpen = false;
        },

        async confirmResetToDefault() {
            if (this.saving || !this.resetUrl) {
                return;
            }

            this.resetModalOpen = false;
            this.saving = true;

            try {
                const response = await fetch(this.resetUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ track: this.track }),
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    showSaveError(parseValidationErrors(data));

                    return;
                }

                if (data.catalog) {
                    this.applyCatalog(data.catalog);
                }

                const notices = Array.isArray(data.notices) ? data.notices : [];

                showSaveSuccess({
                    title: data.message ?? 'Kuis dikembalikan ke default untuk tab ini.',
                    notices,
                });
            } catch {
                showSaveError('Gagal mengembalikan ke default. Periksa koneksi internet lalu coba lagi.');
            } finally {
                this.saving = false;
            }
        },

        questionNumber(index) {
            return index + 1;
        },

        questionPreview(question) {
            const text = (question.question_text ?? '').trim();

            if (text === '') {
                return 'Pertanyaan belum diisi';
            }

            return text.length > 80 ? `${text.slice(0, 80)}…` : text;
        },

        optionsLabel(question) {
            const activeCount = question.options.filter((option) => (option.option_text ?? '').trim() !== '').length;
            const correct = question.options.find((option) => option.is_correct);

            if (activeCount === 0) {
                return 'Tanpa pilihan jawaban';
            }

            if (!correct || !(correct.option_text ?? '').trim()) {
                return `${activeCount} pilihan • jawaban benar belum ditetapkan`;
            }

            return `${activeCount} pilihan jawaban`;
        },

        updateQuestionSortOrder(question) {
            const target = Math.max(1, parseInt(question.sort_order, 10) || 1);
            this.questions = moveItemToOrder(this.questions, question.question_key, target, 'question_key');
        },

        nextSortOrder() {
            if (this.questions.length === 0) {
                return 1;
            }

            return this.questions.length + 1;
        },

        addOption(question) {
            const nextSort =
                question.options.reduce((max, option) => Math.max(max, option.sort_order), 0) + 1;

            question.options.push({
                id: null,
                option_text: '',
                is_correct: question.options.every((option) => !option.is_correct),
                sort_order: nextSort,
            });
        },

        async removeOption(question, index) {
            if (question.options.length <= 2) {
                return;
            }

            const confirmed = await confirmDestructive({
                title: 'Hapus pilihan jawaban?',
                text: 'Pilihan akan hilang dari daftar. Jika sudah pernah dipilih pasien, server akan menolak penghapusan saat Anda menyimpan.',
                confirmText: 'Ya, hapus dari daftar',
            });

            if (!confirmed) {
                return;
            }

            const wasCorrect = question.options[index]?.is_correct;
            question.options.splice(index, 1);

            if (wasCorrect && question.options.length > 0) {
                question.options[0].is_correct = true;
            }
        },

        setCorrectOption(question, index) {
            question.options.forEach((option, optionIndex) => {
                option.is_correct = optionIndex === index;
            });
        },

        async addDraftQuestion() {
            if (!this.newQuestion.question_text.trim()) {
                this.setFlash('Isi teks pertanyaan terlebih dahulu.', 'error');

                return;
            }

            const snapshot = JSON.parse(JSON.stringify(this.questions));
            const previousOpenKey = this.openQuestionKey;
            const draftForm = { ...this.newQuestion };

            const sortedCount = this.sortedQuestions.length;
            const targetOrder =
                this.newQuestion.sort_order && this.newQuestion.sort_order >= 1
                    ? this.newQuestion.sort_order
                    : sortedCount + 1;

            const questionKey = `draft_${Date.now()}`;

            const newQuestion = {
                id: null,
                question_key: questionKey,
                question_text: this.newQuestion.question_text.trim(),
                sort_order: targetOrder,
                is_active: true,
                feedback_correct: '',
                feedback_incorrect: '',
                review_route: this.questions[0]?.review_route ?? this.defaultReviewRoute,
                options: emptyOptions(4),
            };

            this.questions = insertItemAtOrder(this.questions, newQuestion, targetOrder);

            this.startQuestionEdit(newQuestion);

            this.newQuestion = {
                question_text: '',
                sort_order: null,
            };

            const saved = await this.saveCatalog({ intent: 'add_question' });

            if (!saved) {
                this.questions = normalizeQuestionsList(snapshot);
                this.openQuestionKey = previousOpenKey;
                this.newQuestion = draftForm;
            }
        },

        questionRowKey(question) {
            return question.id ?? question.question_key;
        },

        buildPayload() {
            const orderedQuestions = [...this.questions].sort(compareBySortOrder);

            return {
                track: this.track,
                questions: orderedQuestions.map((question) => ({
                    id: question.id,
                    question_key: question.question_key,
                    question_text: question.question_text,
                    sort_order: question.sort_order,
                    is_active: question.is_active,
                    feedback_correct: question.feedback_correct,
                    feedback_incorrect: question.feedback_incorrect,
                    review_route: question.review_route,
                    options: question.options.map((option) => ({
                        id: option.id,
                        option_text: option.option_text,
                        is_correct: option.is_correct,
                        sort_order: option.sort_order,
                    })),
                })),
            };
        },

        applyCatalog(catalog) {
            this.editingQuestionKey = null;
            this.questionEditDraft = null;
            this.questionEditSnapshot = '';
            this.questions = normalizeQuestionsList(catalog?.questions ?? []);
            const openStillExists = this.questions.some((row) => row.question_key === this.openQuestionKey);
            if (!openStillExists) {
                this.openQuestionKey = this.sortedQuestions[0]?.question_key ?? null;
            }
        },

        collectLocalValidationErrors() {
            const errors = [];
            const sorted = this.sortedQuestions;

            sorted.forEach((question, questionIndex) => {
                const preview = this.questionPreview(question);
                const label = preview === 'Pertanyaan belum diisi'
                    ? `Pertanyaan ke-${questionIndex + 1}`
                    : preview;

                if (!(question.question_text ?? '').trim()) {
                    errors.push(`Pertanyaan ke-${questionIndex + 1}: isi teks pertanyaan sebelum menyimpan.`);
                }

                (question.options ?? []).forEach((option, optionIndex) => {
                    if (!(option.option_text ?? '').trim()) {
                        errors.push(`Pertanyaan «${label}»: isi teks pilihan jawaban ke-${optionIndex + 1}.`);
                    }
                });
            });

            return errors;
        },

        successHeadlineForIntent(intent, data) {
            switch (intent) {
                case 'add_question':
                    return 'Pertanyaan ditambahkan';
                case 'update_question':
                    return 'Pertanyaan diperbarui';
                case 'delete_question':
                    return 'Pertanyaan dihapus dari daftar tab';
                case 'save_all':
                    return data.message ?? 'Semua perubahan disimpan';
                default:
                    return data.message ?? 'Perubahan disimpan';
            }
        },

        async saveCatalog(options = {}) {
            if (this.saving || !this.saveUrl) {
                return false;
            }

            const localErrors = this.collectLocalValidationErrors();

            if (localErrors.length > 0) {
                showSaveError(localErrors);

                return false;
            }

            this.saving = true;

            try {
                const response = await fetch(this.saveUrl, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(this.buildPayload()),
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    showSaveError(parseValidationErrors(data));

                    return false;
                }

                if (data.catalog) {
                    this.applyCatalog(data.catalog);
                }

                const notices = Array.isArray(data.notices) ? data.notices : [];
                const headline = this.successHeadlineForIntent(options.intent, data);

                showSaveSuccess({ title: headline, notices });

                return true;
            } catch {
                showSaveError('Gagal menyimpan. Periksa koneksi internet lalu coba lagi.');

                return false;
            } finally {
                this.saving = false;
            }
        },
    };
}

function normalizeOption(option) {
    return {
        id: option?.id ?? null,
        option_text: option?.option_text ?? '',
        is_correct: Boolean(option?.is_correct),
        sort_order: option?.sort_order ?? 1,
    };
}

function normalizeQuestion(question) {
    const options = Array.isArray(question?.options) ? question.options.map(normalizeOption) : [];

    return {
        id: question?.id ?? null,
        question_key: question?.question_key ?? '',
        question_text: question?.question_text ?? '',
        sort_order: question?.sort_order ?? 1,
        is_active: question?.is_active !== false,
        feedback_correct: question?.feedback_correct ?? '',
        feedback_incorrect: question?.feedback_incorrect ?? '',
        review_route: question?.review_route ?? '',
        options,
    };
}

function emptyOptions(count = 4) {
    return Array.from({ length: count }, (_, index) => ({
        id: null,
        option_text: `Pilihan ${index + 1}`,
        is_correct: index === 0,
        sort_order: index + 1,
    }));
}
