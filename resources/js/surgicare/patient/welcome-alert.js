import 'sweetalert2/dist/sweetalert2.min.css';
import Swal from 'sweetalert2';
import { positionSurgicarePatientAlertContainer } from './alert-position.js';

const SLIDE_OUT_MS = 280;

/**
 * @param {{ dismissUrl: string, title: string, description: string, continueUrl: string|null }} config
 */
export function initSurgicareWelcomeAlert(config) {
    const escapeHtml = (value) => {
        const el = document.createElement('div');
        el.textContent = value ?? '';
        return el.innerHTML;
    };

    let dismissed = false;
    let resizeHandler = null;
    let slideOutScheduled = false;

    const dismissWelcome = async () => {
        if (dismissed) {
            return;
        }
        dismissed = true;

        await fetch(config.dismissUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
                Accept: 'application/json',
            },
        });
    };

    const positionWelcomeAlert = () => {
        positionSurgicarePatientAlertContainer(Swal.getContainer());
    };

    const revealWelcomePopup = () => {
        const popup = Swal.getPopup();

        if (! popup) {
            return;
        }

        popup.classList.remove('surgicare-welcome-popup--hidden');
    };

    const cleanupResizeListener = () => {
        if (resizeHandler) {
            window.removeEventListener('resize', resizeHandler);
            resizeHandler = null;
        }
    };

    const html = `
        <p class="font-semibold text-rs-text-primary">${escapeHtml(config.title)}</p>
        <p class="mt-1">${escapeHtml(config.description)}</p>
    `;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    Swal.fire({
        target: document.body,
        toast: false,
        position: 'top-end',
        icon: 'info',
        title: 'Langkah berikutnya',
        html,
        backdrop: false,
        timer: 5000,
        timerProgressBar: true,
        showConfirmButton: Boolean(config.continueUrl),
        confirmButtonText: 'Lanjutkan',
        showCloseButton: true,
        showClass: {
            popup: '',
            backdrop: '',
        },
        hideClass: {
            popup: '',
            backdrop: '',
        },
        customClass: {
            container: 'surgicare-welcome-toast-container',
            popup: 'surgicare-welcome-popup surgicare-welcome-popup--hidden',
        },
        willOpen: () => {
            positionWelcomeAlert();
            Swal.getPopup()?.classList.add('surgicare-welcome-popup--hidden');
        },
        didOpen: () => {
            positionWelcomeAlert();

            if (prefersReducedMotion) {
                revealWelcomePopup();
            } else {
                requestAnimationFrame(() => {
                    positionWelcomeAlert();
                    revealWelcomePopup();
                });
            }

            resizeHandler = () => {
                positionWelcomeAlert();
            };
            window.addEventListener('resize', resizeHandler);
        },
        willClose: () => {
            if (prefersReducedMotion) {
                cleanupResizeListener();
                void dismissWelcome();

                return;
            }

            const popup = Swal.getPopup();

            if (popup && ! popup.classList.contains('surgicare-welcome-popup--out') && ! slideOutScheduled) {
                slideOutScheduled = true;
                popup.classList.remove('surgicare-welcome-popup', 'surgicare-welcome-popup--hidden');
                popup.classList.add('surgicare-welcome-popup--out');

                window.setTimeout(() => {
                    Swal.close();
                }, SLIDE_OUT_MS);

                return false;
            }

            cleanupResizeListener();
            void dismissWelcome();
        },
    }).then((result) => {
        if (result.isConfirmed && config.continueUrl) {
            window.location.assign(config.continueUrl);
        }
    });
}
