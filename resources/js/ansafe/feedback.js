import 'sweetalert2/dist/sweetalert2.min.css';
import Swal from 'sweetalert2';
import { parseValidationErrors } from '../clinical/swal-feedback.js';
import { clinicalStaffToastDidOpen } from '../clinical/staff-alert-position.js';

export { parseValidationErrors };

const escapeHtml = (value) => {
    const el = document.createElement('div');
    el.textContent = value ?? '';

    return el.innerHTML;
};

const swalPopupClass = {
    customClass: {
        confirmButton: 'ansafe-btn-primary rounded-xl px-4 py-2 text-sm font-semibold',
        cancelButton: 'rounded-xl border border-rs-border px-4 py-2 text-sm font-semibold text-rs-text-primary',
        popup: 'rounded-2xl',
    },
};

/**
 * @param {{ title: string, body?: string, notices?: string[] }} options
 */
export function showSaveSuccess({ title, body = '', notices = [] }) {
    const filteredNotices = notices.filter((row) => (row ?? '').trim() !== '');

    if (filteredNotices.length === 0) {
        Swal.fire({
            target: document.body,
            toast: true,
            position: 'top-end',
            icon: 'success',
            title,
            text: body || undefined,
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: clinicalStaffToastDidOpen,
        });

        return;
    }

    const listHtml = filteredNotices
        .map((notice) => `<li class="text-left">${escapeHtml(notice)}</li>`)
        .join('');

    const html = `
        ${body ? `<p class="text-sm text-rs-text-secondary mb-3">${escapeHtml(body)}</p>` : ''}
        <ul class="list-disc space-y-2 pl-5 text-sm text-rs-text-primary">${listHtml}</ul>
    `;

    Swal.fire({
        icon: 'info',
        title,
        html,
        confirmButtonText: 'Mengerti',
        ...swalPopupClass,
    });
}

/**
 * @param {{ title: string, text?: string }} options
 */
export function showInfoAlert({ title, text = '' }) {
    Swal.fire({
        icon: 'info',
        title,
        text: text || undefined,
        confirmButtonText: 'Mengerti',
        ...swalPopupClass,
    });
}

/**
 * @param {string|string[]} message
 * @param {{ errorTitle?: string }} [options]
 */
export function showSaveError(message, options = {}) {
    const errorTitle = options.errorTitle ?? 'Tidak bisa menyimpan';
    const lines = Array.isArray(message) ? message : [message];
    const filtered = lines.filter((row) => (row ?? '').trim() !== '');

    if (filtered.length === 0) {
        Swal.fire({
            icon: 'error',
            title: errorTitle,
            text: 'Periksa isian lalu coba lagi.',
            confirmButtonText: 'Tutup',
            ...swalPopupClass,
        });

        return;
    }

    if (filtered.length === 1) {
        Swal.fire({
            icon: 'error',
            title: errorTitle,
            text: filtered[0],
            confirmButtonText: 'Tutup',
            ...swalPopupClass,
        });

        return;
    }

    const listHtml = filtered
        .map((line) => `<li class="text-left">${escapeHtml(line)}</li>`)
        .join('');

    Swal.fire({
        icon: 'error',
        title: errorTitle,
        html: `<ul class="list-disc space-y-2 pl-5 text-sm text-rs-text-primary">${listHtml}</ul>`,
        confirmButtonText: 'Tutup',
        ...swalPopupClass,
    });
}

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
            cancelButton: 'ansafe-btn-primary rounded-xl px-4 py-2 text-sm font-semibold',
        },
        popup: swalPopupClass.customClass.popup,
    });

    return result.isConfirmed;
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
