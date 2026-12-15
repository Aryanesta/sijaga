import { showPatientSaveError, showPatientSaveSuccess } from './feedback';

export function surgicarePatientEducationChecklist(config) {
    return {
        track: config.track,
        saveUrl: config.saveUrl,
        finalizeUrl: config.finalizeUrl ?? '',
        locked: Boolean(config.checklistLocked),
        readOnly: Boolean(config.checklistReadOnly),
        lockedMessage: config.lockedMessage ?? 'Checklist telah tersimpan. Hubungi perawat jika perlu perubahan.',
        items: { ...config.initialItems },
        masterIds: config.masterIds,
        blockChecklistIds: config.blockChecklistIds ?? {},
        feedbackPartial: config.feedbackPartial,
        feedbackComplete: config.feedbackComplete,
        message: '',
        saving: false,
        finalizing: false,

        init() {
            this.updateFeedback();
            if (this.locked) {
                this.message = this.lockedMessage;
            }
        },

        isChecked(itemId) {
            return Boolean(this.items[itemId]);
        },

        async toggle(itemId, event) {
            if (this.locked || this.readOnly) {
                event.target.checked = this.isChecked(itemId);

                return;
            }

            const checked = event.target.checked;
            this.items[itemId] = checked;
            this.saving = true;

            try {
                const response = await fetch(this.saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        track: this.track,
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

        canFinalize() {
            return !this.locked && !this.readOnly && this.isMasterComplete();
        },

        validationMessageFromResponse(body) {
            if (!body || typeof body !== 'object') {
                return null;
            }

            const errors = body.errors;
            if (errors && typeof errors === 'object') {
                const firstKey = Object.keys(errors)[0];
                const messages = errors[firstKey];

                if (Array.isArray(messages) && messages[0]) {
                    return messages[0];
                }
            }

            if (typeof body.message === 'string' && body.message !== '') {
                return body.message;
            }

            return null;
        },

        async submitChecklist() {
            if (!this.canFinalize() || !this.finalizeUrl) {
                return;
            }

            this.finalizing = true;
            this.message = '';

            try {
                const response = await fetch(this.finalizeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ track: this.track }),
                });

                if (!response.ok) {
                    let errorMessage = 'Gagal mengirim checklist. Coba lagi.';

                    try {
                        const body = await response.json();
                        const fromValidation = this.validationMessageFromResponse(body);

                        if (fromValidation) {
                            errorMessage = fromValidation;
                        }
                    } catch {
                        // keep default message
                    }

                    showPatientSaveError(errorMessage);

                    return;
                }

                this.locked = true;
                this.updateFeedback();
                showPatientSaveSuccess({ title: 'Checklist tersimpan' });
            } catch {
                showPatientSaveError('Gagal mengirim checklist. Coba lagi.');
            } finally {
                this.finalizing = false;
            }
        },

        blockProgress(blockKey) {
            const ids = this.blockChecklistIds[blockKey] ?? [];
            const total = ids.length;

            if (total === 0) {
                return { checked: 0, total: 0 };
            }

            let checked = 0;
            ids.forEach((id) => {
                if (this.items[id]) {
                    checked++;
                }
            });

            return { checked, total };
        },

        masterProgress() {
            const total = this.masterIds.length;
            if (total === 0) {
                return { checked: 0, total: 0 };
            }

            let checked = 0;
            this.masterIds.forEach((id) => {
                if (this.items[id]) {
                    checked++;
                }
            });

            return { checked, total };
        },

        isMasterComplete() {
            const { checked, total } = this.masterProgress();

            return total === 0 || checked === total;
        },

        updateFeedback() {
            if (this.locked) {
                this.message = this.lockedMessage;

                return;
            }

            const { checked, total } = this.masterProgress();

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
