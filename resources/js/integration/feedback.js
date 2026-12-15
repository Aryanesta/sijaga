import 'sweetalert2/dist/sweetalert2.min.css';
import Swal from 'sweetalert2';
import {
    parseValidationErrors,
    showInfoAlert,
    showSaveError,
    showSaveSuccess,
} from '../clinical/swal-feedback.js';

export {
    parseValidationErrors,
    showInfoAlert,
    showSaveError,
    showSaveSuccess,
};

const swalPopupClass = {
    customClass: {
        confirmButton: 'surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold',
        cancelButton: 'rounded-xl border border-rs-border px-4 py-2 text-sm font-semibold text-rs-text-primary',
        popup: 'rounded-2xl',
    },
};

/**
 * @param {{ formErrors?: Record<string, string> }} component
 * @param {Error & { validationBody?: unknown }} error
 */
export function showActionError(component, error) {
    const fromFields = Object.values(component.formErrors ?? {}).filter((row) => (row ?? '').trim() !== '');

    if (fromFields.length > 0) {
        showSaveError(fromFields);

        return;
    }

    const body = error instanceof Error ? error.validationBody : null;
    showSaveError(parseValidationErrors(body ?? {}));
}

/**
 * @param {string} message
 * @param {() => void | Promise<void>} onRetry
 */
export async function showLoadError(message, onRetry) {
    const result = await Swal.fire({
        icon: 'error',
        title: 'Gagal memuat data',
        text: message || 'Periksa koneksi lalu coba lagi.',
        showCancelButton: true,
        confirmButtonText: 'Coba lagi',
        cancelButtonText: 'Tutup',
        focusCancel: true,
        ...swalPopupClass,
    });

    if (result.isConfirmed && typeof onRetry === 'function') {
        await onRetry();
    }
}
