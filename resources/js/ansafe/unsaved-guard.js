/**
 * Shared leave guard for ANSafe admin forms (demo: client-side dirty tracking).
 */

/**
 * @param {Record<string, unknown>} component Alpine component scope (`this` from init)
 * @param {() => boolean} isDirtyFn
 */
export function registerAnsafeUnsavedLeaveGuard(component, isDirtyFn) {
    destroyAnsafeUnsavedLeaveGuard(component);

    component.ansafeUnsavedIsDirtyFn = isDirtyFn;

    component.ansafeBeforeUnloadHandler = (event) => {
        if (!component.ansafeUnsavedIsDirtyFn()) {
            return;
        }

        event.preventDefault();
        event.returnValue = '';
    };

    component.ansafeLeaveClickHandler = (event) => {
        if (!component.ansafeUnsavedIsDirtyFn()) {
            return;
        }

        const anchor = event.target.closest('a[href]');

        if (anchor === null) {
            return;
        }

        if (anchor.hasAttribute('data-allow-unsaved')) {
            return;
        }

        const href = anchor.getAttribute('href');

        if (href === null || href === '' || href.startsWith('#')) {
            return;
        }

        if (anchor.target === '_blank') {
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        component.pendingHref = href;
        component.leaveModalOpen = true;
    };

    window.addEventListener('beforeunload', component.ansafeBeforeUnloadHandler);
    document.addEventListener('click', component.ansafeLeaveClickHandler, true);
}

/**
 * @param {Record<string, unknown>} component
 */
export function destroyAnsafeUnsavedLeaveGuard(component) {
    if (component.ansafeBeforeUnloadHandler) {
        window.removeEventListener('beforeunload', component.ansafeBeforeUnloadHandler);
        component.ansafeBeforeUnloadHandler = null;
    }

    if (component.ansafeLeaveClickHandler) {
        document.removeEventListener('click', component.ansafeLeaveClickHandler, true);
        component.ansafeLeaveClickHandler = null;
    }

    component.ansafeUnsavedIsDirtyFn = null;
}

export function ansafeUnsavedLeaveHandlers() {
    return {
        leaveModalOpen: false,
        pendingHref: null,

        registerUnsavedLeaveGuard(isDirtyFn) {
            registerAnsafeUnsavedLeaveGuard(this, isDirtyFn);
        },

        destroyUnsavedLeaveGuard() {
            destroyAnsafeUnsavedLeaveGuard(this);
        },

        confirmUnsavedLeave() {
            const href = this.pendingHref;

            this.leaveModalOpen = false;
            this.pendingHref = null;

            if (href !== null) {
                window.location.assign(href);
            }
        },

        cancelUnsavedLeave() {
            this.leaveModalOpen = false;
            this.pendingHref = null;
        },

        /**
         * Modal "Simpan": run screen-specific save, stay on page (cancel pending navigation).
         * Implement `performUnsavedSave()` on the Alpine component.
         */
        saveUnsavedLeave() {
            if (typeof this.performUnsavedSave === 'function') {
                this.performUnsavedSave();
            }

            this.leaveModalOpen = false;
            this.pendingHref = null;
        },
    };
}

/**
 * @param {{ title: string, description: string, category_id: string, youtube_url?: string }} initial
 */
export function ansafeEducationFormGuard(initial) {
    const state = {
        snapshot: JSON.stringify({
            title: initial.title ?? '',
            description: initial.description ?? '',
            category_id: initial.category_id ?? '',
            youtube_url: initial.youtube_url ?? '',
        }),
    };

    return {
        ...ansafeUnsavedLeaveHandlers(),
        allowSubmitUnload: false,
        title: initial.title ?? '',
        description: initial.description ?? '',
        category_id: initial.category_id ?? '',
        youtube_url: initial.youtube_url ?? '',

        currentFormSnapshot() {
            return JSON.stringify({
                title: this.title,
                description: this.description,
                category_id: this.category_id,
                youtube_url: this.youtube_url,
            });
        },

        isFormDirty() {
            if (this.allowSubmitUnload) {
                return false;
            }

            return this.currentFormSnapshot() !== state.snapshot;
        },

        markFormSaved() {
            state.snapshot = this.currentFormSnapshot();
            this.allowSubmitUnload = false;
        },

        performUnsavedSave() {
            const form = this.$el.querySelector('form[data-ansafe-unsaved-form]');

            if (form !== null) {
                form.requestSubmit();
            }
        },

        init() {
            registerAnsafeUnsavedLeaveGuard(this, () => this.isFormDirty());

            const form = this.$el.querySelector('form[data-ansafe-unsaved-form]');

            if (form !== null) {
                form.addEventListener(
                    'submit',
                    () => {
                        this.allowSubmitUnload = true;
                    },
                    { capture: true },
                );
            }
        },

        destroy() {
            destroyAnsafeUnsavedLeaveGuard(this);
        },
    };
}
