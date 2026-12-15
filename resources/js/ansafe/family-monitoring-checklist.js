import { showPatientSaveError } from '../surgicare/patient/feedback';

export function ansafeFamilyMonitoringChecklist(config) {
    const allItemIds = config.allItemIds ?? [];
    const blockChecklistIds = config.blockChecklistIds ?? {};
    const saveUrl = config.saveUrl ?? '';
    const readOnly = Boolean(config.readOnly);
    const feedbackPartial = config.feedbackPartial ?? '';
    const feedbackComplete = config.feedbackComplete ?? '';

    return {
        items: {},
        blockChecklistIds,
        allItemIds,
        readOnly,
        feedbackPartial,
        feedbackComplete,
        message: '',
        saving: false,

        init() {
            const initial = config.initialItems ?? {};
            for (const id of allItemIds) {
                this.items[id] = Boolean(initial[id]);
            }

            this.updateFeedback();
        },

        isChecked(itemId) {
            return Boolean(this.items[itemId]);
        },

        async toggle(itemId, event) {
            if (this.readOnly) {
                event.target.checked = this.isChecked(itemId);

                return;
            }

            const checked = event.target.checked;
            this.items[itemId] = checked;
            this.saving = true;

            try {
                const response = await fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        checked,
                    }),
                });

                if (!response.ok) {
                    throw new Error('save failed');
                }

                this.updateFeedback();
            } catch {
                this.items[itemId] = !checked;
                event.target.checked = !checked;
                showPatientSaveError('Gagal menyimpan centang. Silakan coba lagi.');
            } finally {
                this.saving = false;
            }
        },

        blockProgress(blockKey) {
            const ids = this.blockChecklistIds[blockKey] ?? [];
            const total = ids.length;
            if (total === 0) {
                return { checked: 0, total: 0 };
            }

            let checked = 0;
            for (const id of ids) {
                if (this.isChecked(id)) {
                    checked += 1;
                }
            }

            return { checked, total };
        },

        overallProgress() {
            const total = this.allItemIds.length;
            if (total === 0) {
                return { checked: 0, total: 0, percent: 0 };
            }

            let checked = 0;
            for (const id of this.allItemIds) {
                if (this.isChecked(id)) {
                    checked += 1;
                }
            }

            const percent = Math.round((checked / total) * 100);

            return { checked, total, percent };
        },

        updateFeedback() {
            const { checked, total } = this.overallProgress();

            if (total === 0) {
                this.message = '';

                return;
            }

            if (checked === total) {
                this.message = this.feedbackComplete;

                return;
            }

            this.message = `${checked}/${total} — ${this.feedbackPartial}`;
        },
    };
}
