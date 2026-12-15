import { showPatientInfo } from './feedback';

/**
 * @param {string} message
 */
export function showPatientNavLockAlert(message) {
    showPatientInfo(message, 'Belum bisa dibuka');
}

export function initSurgicarePatientPortalAlerts() {
    const accessDeniedEl = document.getElementById('surgicare-portal-access-denied');

    if (! accessDeniedEl?.textContent?.trim()) {
        return;
    }

    try {
        const message = JSON.parse(accessDeniedEl.textContent);

        if (typeof message === 'string' && message.trim() !== '') {
            showPatientInfo(message, 'Belum bisa dibuka');
        }
    } catch {
        // ignore malformed payload
    }
}
