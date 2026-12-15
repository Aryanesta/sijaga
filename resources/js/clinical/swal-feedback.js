import 'sweetalert2/dist/sweetalert2.min.css';
import Swal from 'sweetalert2';
import { clinicalStaffToastDidOpen } from './staff-alert-position.js';

const escapeHtml = (value) => {
    const el = document.createElement('div');
    el.textContent = value ?? '';

    return el.innerHTML;
};

const swalPopupClass = {
    customClass: {
        confirmButton: 'surgicare-btn-primary rounded-xl px-4 py-2 text-sm font-semibold',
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
 * @param {Record<string, unknown>} data
 * @returns {string[]}
 */
export function parseValidationErrors(data) {
    const errors = data?.errors;

    if (errors && typeof errors === 'object') {
        const lines = Object.values(errors).flat().filter((row) => (row ?? '').trim() !== '');

        if (lines.length > 0) {
            return lines;
        }
    }

    const message = typeof data?.message === 'string' ? data.message.trim() : '';

    if (message !== '' && ! looksLikeRawLaravelPath(message)) {
        return [message];
    }

    return ['Validasi gagal. Periksa isian lalu coba lagi.'];
}

/**
 * @param {string} message
 */
function looksLikeRawLaravelPath(message) {
    return (
        /^(The )?(sections\.|questions\.|page\.)/.test(message)
        || /field is required\.?$/i.test(message)
    );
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
        ...swalPopupClass,
    });

    return result.isConfirmed;
}
