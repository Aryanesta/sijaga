import { confirmDestructive } from './feedback.js';

export function ansafeEducationVideoActions() {
    return {
        /**
         * @param {HTMLFormElement|null} form
         * @param {{ title: string, text: string, confirmText?: string }} options
         */
        async confirmAndSubmit(form, { title, text, confirmText }) {
            if (!form) {
                return;
            }

            const confirmed = await confirmDestructive({ title, text, confirmText });

            if (confirmed) {
                form.requestSubmit();
            }
        },
    };
}
