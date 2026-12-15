import { showAnsafePatientSaveError, showAnsafePatientSaveSuccess } from './feedback.js';

/**
 * SweetAlert toasts for Laravel session flash and validation errors on ANSafe patient portal pages.
 */
export function initAnsafePatientSessionFlash() {
    if (! document.body.classList.contains('ansafe-patient-canvas')) {
        return;
    }

    const statusEl = document.getElementById('ansafe-patient-session-flash');

    if (statusEl?.textContent?.trim()) {
        let message = '';

        try {
            message = JSON.parse(statusEl.textContent);
        } catch {
            message = statusEl.textContent.trim();
        }

        if (typeof message === 'string' && message.trim() !== '') {
            showAnsafePatientSaveSuccess({ title: message.trim() });
        }

        statusEl.remove();
    }

    const validationEl = document.getElementById('ansafe-patient-validation-flash');

    if (validationEl?.textContent?.trim()) {
        try {
            const lines = JSON.parse(validationEl.textContent);

            if (Array.isArray(lines) && lines.length > 0) {
                showAnsafePatientSaveError(lines);
            }
        } catch {
            // ignore malformed payload
        }

        validationEl.remove();
    }
}
