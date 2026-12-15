import Swal from 'sweetalert2';

export {
    parseValidationErrors,
    showInfoAlert,
    showSaveError,
    showSaveSuccess,
} from '../../clinical/swal-feedback.js';

const swalPopupClass = {
    customClass: {
        confirmButton: 'surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold',
        cancelButton: 'rounded-xl border border-rs-border px-4 py-2 text-sm font-semibold text-rs-text-primary',
        popup: 'rounded-2xl',
    },
};

/**
 * @param {{ title: string, text: string, confirmText?: string }} options
 */
export async function confirmDestructive({ title, text, confirmText = 'Ya, hapus' }) {
    const result = await Swal.fire({
        icon: 'warning',
        title,
        text,
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        focusCancel: true,
        customClass: {
            ...swalPopupClass.customClass,
            confirmButton:
                'rounded-xl border border-rs-emergency/40 bg-rs-emergency px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rs-emergency-dark',
            cancelButton: 'surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold',
        },
        popup: swalPopupClass.customClass.popup,
    });

    return result.isConfirmed;
}
