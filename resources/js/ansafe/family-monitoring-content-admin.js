import {
    confirmDestructive,
    parseValidationErrors,
    showSaveError,
    showSaveSuccess,
} from './feedback.js';
import {
    compareBySortOrder,
    insertItemAtOrder,
    moveItemToOrder,
    renumberSortOrders,
} from '../surgicare/sort-order-list';
import {
    moveSectionToOrder,
    sortOrderToSectionKey,
} from '../surgicare/guide-content-admin.js';

function normalizeTopic(topic) {
    return {
        title: topic?.title ?? '',
        points: Array.isArray(topic?.points) ? [...topic.points] : [],
    };
}

function normalizeSectionsList(sections) {
    const normalized = sections.map(normalizeSection);
    const sorted = [...normalized].sort(compareBySortOrder);
    renumberSortOrders(sorted);

    return sorted;
}

function normalizeSection(section) {
    return {
        id: section.id ?? null,
        section_key: section.section_key ?? '',
        title: section.title ?? '',
        is_published: Boolean(section.is_published),
        sort_order: section.sort_order ?? 1,
        why_important: section.why_important ?? '',
        topics: Array.isArray(section.topics) ? section.topics.map(normalizeTopic) : [],
        family_notes: Array.isArray(section.family_notes) ? [...section.family_notes] : [],
        checklist_items: (section.checklist_items ?? []).map((item) => ({
            id: item.id,
            item_key: item.item_key,
            item_text: item.item_text,
            sort_order: item.sort_order,
            is_active: Boolean(item.is_active),
        })),
    };
}

function clonePage(page) {
    return JSON.parse(JSON.stringify(page));
}

function pageFromCatalog(catalog) {
    const pageContent = catalog?.page?.content ?? {};
    const introWhy = pageContent.intro_why ?? {};
    const whenToCall = pageContent.when_to_call_nurse ?? {};

    const mainSteps = Array.isArray(introWhy.main_steps) ? [...introWhy.main_steps] : [];

    const whenPoints = Array.isArray(whenToCall.points) ? [...whenToCall.points] : [];

    return {
        title: catalog?.page?.title ?? '',
        is_published: Boolean(catalog?.page?.is_published),
        intro: pageContent.intro ?? '',
        disclaimer: pageContent.disclaimer ?? '',
        intro_why_body: introWhy.body ?? '',
        intro_why_main_steps: mainSteps,
        when_to_call_points: whenPoints,
        when_to_call_fall_paragraph: whenToCall.fall_paragraph ?? '',
        when_to_call_principle: whenToCall.principle ?? '',
    };
}

export function ansafeFamilyMonitoringContentAdmin(config) {
    return {
        sortOrderToSectionKey,
        saveUrl: config.saveUrl ?? '',
        resetUrl: config.resetUrl ?? '',
        saving: false,
        resetModalOpen: false,
        page: pageFromCatalog(config.catalog),
        sections: normalizeSectionsList(config.catalog?.sections ?? []),
        openSectionKey: null,
        pageSettingsEditing: false,
        pageEditDraft: null,
        pageEditSnapshot: '',
        editingTopicKey: null,
        topicEditDraft: null,
        topicEditSnapshot: '',
        deleteSectionModalOpen: false,
        sectionPendingDelete: null,
        deleteTopicModalOpen: false,
        topicPendingDelete: null,
        sectionPublishModalOpen: false,
        sectionPendingPublish: null,
        newSection: {
            title: '',
            sort_order: null,
            why_important: '',
            topics: [],
            family_notes: [],
            checklist_items: [],
        },

        get sortedSections() {
            return [...this.sections].sort(compareBySortOrder);
        },

        init() {
            this.openSectionKey = this.sortedSections[0]?.section_key ?? null;
        },

        handleEscapeKey() {
            if (this.resetModalOpen) {
                this.cancelResetToDefault();

                return;
            }

            if (this.sectionPublishModalOpen) {
                this.cancelSectionPublish();

                return;
            }

            if (this.deleteTopicModalOpen) {
                this.cancelRemoveTopic();

                return;
            }

            if (this.deleteSectionModalOpen) {
                this.cancelRemoveSection();

                return;
            }

            if (this.editingTopicKey) {
                this.cancelTopicEdit();

                return;
            }

            if (this.pageSettingsEditing) {
                this.cancelPageSettingsEdit();
            }
        },

        pagePreviewIsEmpty(value) {
            return (value ?? '').trim() === '';
        },

        truncatePreview(text, maxLength = 140) {
            const value = (text ?? '').trim();

            if (value === '') {
                return '';
            }

            if (value.length <= maxLength) {
                return value;
            }

            return `${value.slice(0, maxLength).trim()}…`;
        },

        topicKey(sectionKey, topicIndex) {
            return `${sectionKey}:${topicIndex}`;
        },

        isTopicEditing(sectionKey, topicIndex) {
            return this.editingTopicKey === this.topicKey(sectionKey, topicIndex);
        },

        topicPreviewTitle(topic) {
            const title = (topic?.title ?? '').trim();

            return title === '' ? 'Judul topik belum diisi' : title;
        },

        topicFilledPoints(topic) {
            return (topic?.points ?? []).filter((point) => (point ?? '').trim() !== '');
        },

        startPageSettingsEdit() {
            if (this.pageSettingsEditing) {
                return;
            }

            this.pageEditDraft = clonePage(this.page);
            this.pageEditSnapshot = JSON.stringify(this.page);
            this.pageSettingsEditing = true;
        },

        cancelPageSettingsEdit() {
            this.pageSettingsEditing = false;
            this.pageEditDraft = null;
            this.pageEditSnapshot = '';
        },

        async savePageSettings() {
            if (!this.pageSettingsEditing || this.pageEditDraft === null) {
                return;
            }

            const pageBefore = clonePage(this.page);
            this.page = clonePage(this.pageEditDraft);

            const saved = await this.saveCatalog({ intent: 'update_page' });

            if (saved) {
                this.cancelPageSettingsEdit();
            } else {
                this.page = pageBefore;
            }
        },

        startTopicEdit(section, topicIndex) {
            const key = this.topicKey(section.section_key, topicIndex);

            if (this.editingTopicKey === key) {
                return;
            }

            if (this.editingTopicKey) {
                this.cancelTopicEdit();
            }

            const topic = section.topics[topicIndex];
            this.editingTopicKey = key;
            this.topicEditDraft = normalizeTopic(topic);
            this.topicEditSnapshot = JSON.stringify(this.topicEditDraft);
        },

        cancelTopicEdit() {
            if (!this.editingTopicKey) {
                return;
            }

            const [sectionKey, indexPart] = this.editingTopicKey.split(':');
            const topicIndex = parseInt(indexPart, 10);
            const section = this.sections.find((row) => row.section_key === sectionKey);

            if (section && this.topicEditSnapshot) {
                section.topics[topicIndex] = JSON.parse(this.topicEditSnapshot);
            }

            this.editingTopicKey = null;
            this.topicEditDraft = null;
            this.topicEditSnapshot = '';
        },

        async saveTopicEdit(section) {
            if (!this.editingTopicKey || this.topicEditDraft === null) {
                return;
            }

            const [sectionKey, indexPart] = this.editingTopicKey.split(':');

            if (sectionKey !== section.section_key) {
                return;
            }

            const topicIndex = parseInt(indexPart, 10);
            const topicsBefore = JSON.parse(JSON.stringify(section.topics));

            section.topics[topicIndex] = normalizeTopic(this.topicEditDraft);

            const saved = await this.saveCatalog({ intent: 'update_section' });

            if (saved) {
                this.editingTopicKey = null;
                this.topicEditDraft = null;
                this.topicEditSnapshot = '';
            } else {
                section.topics = topicsBefore;
            }
        },

        requestRemoveTopic(section, topicIndex) {
            this.topicPendingDelete = { section, topicIndex };
            this.deleteTopicModalOpen = true;
        },

        cancelRemoveTopic() {
            this.deleteTopicModalOpen = false;
            this.topicPendingDelete = null;
        },

        topicPendingDeleteTitle() {
            const pending = this.topicPendingDelete;

            if (!pending) {
                return 'Judul topik belum diisi';
            }

            const topic = pending.section.topics[pending.topicIndex];

            return this.topicPreviewTitle(topic);
        },

        async confirmRemoveTopic() {
            const pending = this.topicPendingDelete;

            if (!pending || this.saving) {
                return;
            }

            const { section, topicIndex } = pending;
            const snapshot = JSON.parse(JSON.stringify(this.sections));

            if (this.isTopicEditing(section.section_key, topicIndex)) {
                this.editingTopicKey = null;
                this.topicEditDraft = null;
                this.topicEditSnapshot = '';
            }

            this.cancelRemoveTopic();
            section.topics.splice(topicIndex, 1);

            const saved = await this.saveCatalog({ intent: 'update_section' });

            if (!saved) {
                this.sections = normalizeSectionsList(snapshot);
            }
        },

        setFlash(message, tone = 'info') {
            if (tone === 'error') {
                showSaveError(message);

                return;
            }

            showSaveSuccess({ title: message });
        },

        requestSectionPublishToggle(section) {
            if (this.saving) {
                return;
            }

            this.sectionPendingPublish = {
                section,
                nextPublished: !section.is_published,
            };
            this.sectionPublishModalOpen = true;
        },

        cancelSectionPublish() {
            this.sectionPublishModalOpen = false;
            this.sectionPendingPublish = null;
        },

        sectionPublishModalTitle() {
            if (!this.sectionPendingPublish?.nextPublished) {
                return 'Jadikan draft?';
            }

            return 'Terbitkan ke portal pasien?';
        },

        sectionPublishModalBody() {
            const pending = this.sectionPendingPublish;

            if (!pending) {
                return '';
            }

            const title = (pending.section.title ?? '').trim() || 'Judul belum diisi';

            if (pending.nextPublished) {
                return `Materi «${title}» akan tampil untuk keluarga di portal pasien.`;
            }

            return `Materi «${title}» tidak lagi ditampilkan ke keluarga di portal pasien (status draft).`;
        },

        async confirmSectionPublish() {
            const pending = this.sectionPendingPublish;

            if (!pending || this.saving) {
                return;
            }

            const { section, nextPublished } = pending;
            const snapshot = JSON.parse(JSON.stringify(this.sections));

            this.cancelSectionPublish();
            section.is_published = nextPublished;

            const saved = await this.saveCatalog({ intent: 'update_section' });

            if (!saved) {
                this.sections = normalizeSectionsList(snapshot);
            }
        },

        requestRemoveSection(section) {
            this.sectionPendingDelete = section;
            this.deleteSectionModalOpen = true;
        },

        cancelRemoveSection() {
            this.deleteSectionModalOpen = false;
            this.sectionPendingDelete = null;
        },

        removeSectionFromList(sectionKey) {
            const remaining = this.sections.filter((row) => row.section_key !== sectionKey);
            renumberSortOrders(remaining.sort(compareBySortOrder));
            this.sections = remaining;

            if (this.openSectionKey === sectionKey) {
                this.openSectionKey = this.sortedSections[0]?.section_key ?? null;
            }
        },

        async confirmRemoveSection() {
            const section = this.sectionPendingDelete;

            if (!section || this.saving) {
                return;
            }

            const snapshot = JSON.parse(JSON.stringify(this.sections));
            const key = section.section_key;

            this.cancelRemoveSection();
            this.removeSectionFromList(key);

            const saved = await this.saveCatalog({ intent: 'delete_section' });

            if (!saved) {
                this.sections = normalizeSectionsList(snapshot);
                const openStillExists = this.sections.some((row) => row.section_key === this.openSectionKey);

                if (!openStillExists) {
                    this.openSectionKey = this.sortedSections[0]?.section_key ?? null;
                }
            }
        },

        toggleSection(key) {
            this.openSectionKey = this.openSectionKey === key ? null : key;
        },

        isSectionOpen(key) {
            return this.openSectionKey === key;
        },

        sectionNumber(index) {
            return index + 1;
        },

        sectionLetter(index) {
            return sortOrderToSectionKey(index + 1).toUpperCase();
        },

        previewNewSectionLetter() {
            const sortedCount = this.sortedSections.length;
            const target =
                this.newSection.sort_order && this.newSection.sort_order >= 1
                    ? this.newSection.sort_order
                    : sortedCount + 1;
            const position = Math.min(Math.max(target, 1), sortedCount + 1);

            return sortOrderToSectionKey(position).toUpperCase();
        },

        updateSectionSortOrder(section) {
            const target = Math.max(1, parseInt(section.sort_order, 10) || 1);
            this.sections = moveSectionToOrder(this.sections, section.section_key, target);
        },

        addIntroWhyStep() {
            const target = this.pageSettingsEditing ? this.pageEditDraft : this.page;
            target.intro_why_main_steps.push('');
        },

        removeIntroWhyStep(index) {
            const target = this.pageSettingsEditing ? this.pageEditDraft : this.page;
            target.intro_why_main_steps.splice(index, 1);
        },

        addWhenToCallPoint() {
            const target = this.pageSettingsEditing ? this.pageEditDraft : this.page;
            target.when_to_call_points.push('');
        },

        removeWhenToCallPoint(index) {
            const target = this.pageSettingsEditing ? this.pageEditDraft : this.page;
            target.when_to_call_points.splice(index, 1);
        },

        addTopic(section) {
            section.topics.push({ title: '', points: [] });
            this.startTopicEdit(section, section.topics.length - 1);
        },

        addTopicPointToDraft() {
            if (this.topicEditDraft === null) {
                return;
            }

            this.topicEditDraft.points.push('');
        },

        removeTopicPointFromDraft(index) {
            if (this.topicEditDraft === null) {
                return;
            }

            this.topicEditDraft.points.splice(index, 1);
        },

        addFamilyNote(section) {
            section.family_notes.push('');
        },

        removeFamilyNote(section, index) {
            section.family_notes.splice(index, 1);
        },

        addChecklistItem(section) {
            const nextSort =
                section.checklist_items.reduce((max, item) => Math.max(max, item.sort_order), 0) + 1;

            section.checklist_items.push({
                id: null,
                item_key: `draft_${Date.now()}`,
                item_text: '',
                sort_order: nextSort,
                is_active: true,
            });
        },

        async removeChecklistItem(section, index) {
            const confirmed = await confirmDestructive({
                title: 'Hapus item checklist?',
                text: 'Item akan hilang dari daftar. Klik «Simpan semua perubahan» agar perubahan tersimpan di server.',
                confirmText: 'Ya, hapus dari daftar',
            });

            if (!confirmed) {
                return;
            }

            section.checklist_items.splice(index, 1);
        },

        async addDraftSection() {
            if (!this.newSection.title.trim()) {
                this.setFlash('Isi judul materi terlebih dahulu.', 'error');

                return;
            }

            const snapshot = JSON.parse(JSON.stringify(this.sections));
            const previousOpenKey = this.openSectionKey;
            const draftForm = { ...this.newSection };

            const sortedCount = this.sortedSections.length;
            const targetOrder =
                this.newSection.sort_order && this.newSection.sort_order >= 1
                    ? this.newSection.sort_order
                    : sortedCount + 1;

            const sectionKey = `sec_${Date.now()}`;

            const newSection = {
                id: null,
                section_key: sectionKey,
                title: this.newSection.title.trim(),
                is_published: false,
                sort_order: targetOrder,
                why_important: this.newSection.why_important,
                topics: [],
                family_notes: [],
                checklist_items: [],
            };

            this.sections = insertItemAtOrder(this.sections, newSection, targetOrder);
            this.openSectionKey = sectionKey;

            this.newSection = {
                title: '',
                sort_order: null,
                why_important: '',
                topics: [],
                family_notes: [],
                checklist_items: [],
            };

            const saved = await this.saveCatalog({ intent: 'add_section' });

            if (!saved) {
                this.sections = normalizeSectionsList(snapshot);
                this.openSectionKey = previousOpenKey;
                this.newSection = draftForm;
            }
        },

        checklistLabel(section) {
            const active = section.checklist_items.filter((item) => item.is_active);

            if (active.length === 0) {
                return 'Tanpa checklist';
            }

            return `${active.length} item checklist`;
        },

        collectLocalValidationErrors() {
            const errors = [];
            const sorted = this.sortedSections;

            sorted.forEach((section, sectionIndex) => {
                const title = (section.title ?? '').trim() || 'Judul belum diisi';
                const sortOrder = section.sort_order ?? sectionIndex + 1;

                (section.checklist_items ?? []).forEach((item, itemIndex) => {
                    if (!(item.item_text ?? '').trim()) {
                        errors.push(
                            `Materi «${title}» (urutan ${sortOrder}): isi teks pernyataan checklist item ke-${itemIndex + 1}.`,
                        );
                    }
                });
            });

            return errors;
        },

        buildPayload() {
            const orderedSections = [...this.sections].sort(compareBySortOrder);

            return {
                page: {
                    title: this.page.title,
                    is_published: this.page.is_published,
                    intro: this.page.intro,
                    disclaimer: this.page.disclaimer,
                    intro_why_body: this.page.intro_why_body,
                    intro_why_main_steps: this.page.intro_why_main_steps,
                    when_to_call_points: this.page.when_to_call_points,
                    when_to_call_fall_paragraph: this.page.when_to_call_fall_paragraph,
                    when_to_call_principle: this.page.when_to_call_principle,
                    summary_checklist: [],
                },
                sections: orderedSections.map((section) => ({
                    id: section.id,
                    section_key: section.section_key,
                    title: section.title,
                    sort_order: section.sort_order,
                    is_published: section.is_published,
                    why_important: section.why_important,
                    topics: section.topics,
                    family_notes: section.family_notes,
                    checklist_items: section.checklist_items.map((item) => ({
                        id: item.id,
                        item_key: item.item_key,
                        item_text: item.item_text,
                        sort_order: item.sort_order,
                        is_active: item.is_active,
                    })),
                })),
            };
        },

        applyCatalog(catalog) {
            this.page = pageFromCatalog(catalog);
            this.sections = normalizeSectionsList(catalog?.sections ?? []);
            this.pageSettingsEditing = false;
            this.pageEditDraft = null;
            this.pageEditSnapshot = '';
            this.editingTopicKey = null;
            this.topicEditDraft = null;
            this.topicEditSnapshot = '';
            const openStillExists = this.sections.some((row) => row.section_key === this.openSectionKey);
            if (!openStillExists) {
                this.openSectionKey = this.sortedSections[0]?.section_key ?? null;
            }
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
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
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
                    title: data.message ?? 'Materi keluarga dikembalikan ke default.',
                    notices,
                });
            } catch {
                showSaveError('Gagal mengembalikan ke default. Periksa koneksi internet lalu coba lagi.');
            } finally {
                this.saving = false;
            }
        },

        successHeadlineForIntent(intent, data) {
            switch (intent) {
                case 'add_section':
                    return 'Materi ditambahkan';
                case 'update_section':
                    return 'Materi diperbarui';
                case 'update_page':
                    return 'Pengaturan halaman disimpan';
                case 'delete_section':
                    return 'Materi dihapus';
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
