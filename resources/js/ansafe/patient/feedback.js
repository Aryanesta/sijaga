import 'sweetalert2/dist/sweetalert2.min.css';
import Swal from 'sweetalert2';
import { positionAnsafePatientAlertContainer } from './alert-position.js';

const patientToastClass = {
    container: 'ansafe-patient-toast-container',
};

/**
 * @param {{ title: string, body?: string }} options
 */
export function showAnsafePatientSaveSuccess({ title, body = '' }) {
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
        customClass: patientToastClass,
        didOpen: () => {
            positionAnsafePatientAlertContainer(Swal.getContainer());
        },
    });
}

/**
 * @param {string|string[]} message
 */
export function showAnsafePatientSaveError(message) {
    const lines = Array.isArray(message) ? message : [message];
    const filtered = lines.filter((row) => (row ?? '').trim() !== '');
    const text =
        filtered.length === 0
            ? 'Periksa isian lalu coba lagi.'
            : filtered.length === 1
              ? filtered[0]
              : filtered.join('\n');

    Swal.fire({
        target: document.body,
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: 'Periksa isian Anda',
        text,
        showConfirmButton: false,
        timer: 4500,
        timerProgressBar: true,
        customClass: patientToastClass,
        didOpen: () => {
            positionAnsafePatientAlertContainer(Swal.getContainer());
        },
    });
}
