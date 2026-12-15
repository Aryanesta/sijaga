import { showSaveError, showSaveSuccess } from './feedback.js';

/**
 * Show SweetAlert toasts for Laravel session flash and validation errors on ANGSMART pages.
 */
export function initAngsmartSessionFlash() {
    if (!document.body.classList.contains('angsmart-theme')) {
        return;
    }

    const statusEl = document.getElementById('angsmart-session-flash');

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

    const validationEl = document.getElementById('angsmart-validation-flash');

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
