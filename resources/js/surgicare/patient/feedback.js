import 'sweetalert2/dist/sweetalert2.min.css';
import Swal from 'sweetalert2';
import {
    parseValidationErrors,
    showSaveError,
} from '../../clinical/swal-feedback.js';
import { positionSurgicarePatientAlertContainer } from './alert-position.js';

export { parseValidationErrors };

const patientToastClass = {
    container: 'surgicare-patient-toast-container',
};

/**
 * @param {{ title: string, body?: string }} options
 */
export function showPatientSaveSuccess({ title, body = '' }) {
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
            positionSurgicarePatientAlertContainer(Swal.getContainer());
        },
    });
}

/**
 * @param {string|string[]} message
 */
export function showPatientSaveError(message) {
    showSaveError(message, { errorTitle: 'Periksa isian Anda' });
}

/**
 * @param {string} text
 * @param {string} [title]
 */
export function showPatientInfo(text, title = 'Informasi') {
    Swal.fire({
        target: document.body,
        toast: true,
        position: 'top-end',
        icon: 'info',
        title,
        text: text || undefined,
        showConfirmButton: false,
        timer: 4500,
        timerProgressBar: true,
        customClass: patientToastClass,
        didOpen: () => {
            positionSurgicarePatientAlertContainer(Swal.getContainer());
        },
    });
}
