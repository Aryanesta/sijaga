/**
 * Fixed top-end placement for Surgicare patient portal SweetAlert containers.
 */
export const viewportEdgePadding = () =>
    window.matchMedia('(min-width: 1024px)').matches ? 32 : 16;

/**
 * @param {HTMLElement|null|undefined} container
 */
export function positionSurgicarePatientAlertContainer(container) {
    if (! container) {
        return;
    }

    const header = document.querySelector('.surgicare-patient-header');
    const pad = viewportEdgePadding();

    container.style.position = 'fixed';
    container.style.left = 'auto';
    container.style.bottom = 'auto';
    container.style.width = 'auto';
    container.style.padding = '0';
    container.style.transform = 'none';
    container.style.zIndex = '1060';
    container.style.right = `${pad}px`;
    container.style.top = header
        ? `${header.getBoundingClientRect().bottom + 8}px`
        : `${pad}px`;
}
