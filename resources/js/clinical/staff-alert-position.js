import Swal from 'sweetalert2';

/**
 * Fixed top-end placement for clinical staff/admin SweetAlert toast containers.
 */

const staffAdminRootSelector =
    '.ansafe-admin, .angsmart-admin, .surgicare-admin, .mdp-admin';

const toastGapPx = 8;

export const viewportEdgePadding = () =>
    window.matchMedia('(min-width: 1024px)').matches ? 32 : 16;

/**
 * @returns {number}
 */
function resolveClinicalStaffChromeBottom() {
    const root = document.querySelector(staffAdminRootSelector);

    if (! root) {
        return viewportEdgePadding();
    }

    const header = root.querySelector('header.sticky');

    if (! header) {
        return viewportEdgePadding();
    }

    let bottom = header.getBoundingClientRect().bottom;
    const sibling = header.nextElementSibling;

    if (sibling?.classList.contains('md:hidden')) {
        bottom = Math.max(bottom, sibling.getBoundingClientRect().bottom);
    }

    return bottom;
}

/**
 * @param {HTMLElement|null|undefined} container
 */
export function positionClinicalStaffAlertContainer(container) {
    if (! container) {
        return;
    }

    if (! document.querySelector(staffAdminRootSelector)) {
        return;
    }

    const pad = viewportEdgePadding();
    const chromeBottom = resolveClinicalStaffChromeBottom();

    container.style.position = 'fixed';
    container.style.left = 'auto';
    container.style.bottom = 'auto';
    container.style.width = 'auto';
    container.style.padding = '0';
    container.style.transform = 'none';
    container.style.zIndex = '1060';
    container.style.right = `${pad}px`;
    container.style.top = `${chromeBottom + toastGapPx}px`;
}

export function clinicalStaffToastDidOpen() {
    positionClinicalStaffAlertContainer(Swal.getContainer());
}
