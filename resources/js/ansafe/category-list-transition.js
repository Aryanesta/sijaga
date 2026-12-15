const DEFAULT_MS = 200;

/**
 * Fade the video grid out, swap category filter, then fade back in.
 *
 * @param {Record<string, unknown> & { categoryFilter: string, listTransitioning?: boolean, $nextTick: (cb?: () => void) => void }} component
 * @param {string} categoryId
 */
export function applyCategoryFilterChange(component, categoryId) {
    if (categoryId === component.categoryFilter) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        component.categoryFilter = categoryId;

        return;
    }

    component.listTransitioning = true;

    if (component._categoryListTransitionTimer != null) {
        window.clearTimeout(component._categoryListTransitionTimer);
    }

    component._categoryListTransitionTimer = window.setTimeout(() => {
        component.categoryFilter = categoryId;
        component.$nextTick(() => {
            requestAnimationFrame(() => {
                component.listTransitioning = false;
            });
        });
        component._categoryListTransitionTimer = null;
    }, DEFAULT_MS);
}

/**
 * @param {Record<string, unknown>} component
 */
export function clearCategoryListTransition(component) {
    if (component._categoryListTransitionTimer != null) {
        window.clearTimeout(component._categoryListTransitionTimer);
        component._categoryListTransitionTimer = null;
    }
}
