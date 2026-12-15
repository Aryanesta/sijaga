import { showSaveError, showSaveSuccess } from './feedback.js';

/**
 * SweetAlert toasts for Laravel session flash and validation errors on ANSafe staff pages.
 */
export function initAnsafeSessionFlash() {
    if (!document.body.classList.contains('ansafe-admin')) {
        return;
    }

    const statusEl = document.getElementById('ansafe-session-flash');

    if (statusEl?.textContent?.trim()) {
        let message = '';

        try {
            message = JSON.parse(statusEl.textContent);
        } catch {
            message = statusEl.textContent.trim();
        }

        if (typeof message === 'string' && message.trim() !== '') {
            showSaveSuccess({ title: message.trim() });
        }

        statusEl.remove();
    }

    const validationEl = document.getElementById('ansafe-validation-flash');

    if (validationEl?.textContent?.trim()) {
        try {
            const lines = JSON.parse(validationEl.textContent);

            if (Array.isArray(lines) && lines.length > 0) {
                showSaveError(lines);
            }
        } catch {
            // ignore malformed payload
        }

        validationEl.remove();
    }
}
