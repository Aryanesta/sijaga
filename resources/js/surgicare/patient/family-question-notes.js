import { showPatientSaveError, showPatientSaveSuccess } from './feedback';

export function surgicareFamilyQuestionNotes(config) {
    return {
        saveUrl: config.saveUrl,
        readOnly: Boolean(config.readOnly),
        notes: config.initialNotes ?? '',
        saving: false,

        appendTemplate(text) {
            if (this.readOnly) {
                return;
            }
            const trimmed = (this.notes ?? '').trim();
            if (trimmed === '') {
                this.notes = text;

                return;
            }

            if (this.notes.includes(text)) {
                return;
            }

            this.notes = `${trimmed}\n- ${text}`;
        },

        async save() {
            if (this.readOnly) {
                return;
            }

            this.saving = true;

            try {
                const response = await fetch(this.saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ notes: this.notes }),
                });

                if (!response.ok) {
                    throw new Error('save failed');
                }

                const data = await response.json();
                this.notes = data.notes ?? this.notes;
                showPatientSaveSuccess({ title: 'Catatan tersimpan' });
            } catch {
                showPatientSaveError('Gagal menyimpan catatan. Silakan coba lagi.');
            } finally {
                this.saving = false;
            }
        },
    };
}
