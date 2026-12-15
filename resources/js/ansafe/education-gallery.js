import {
    applyCategoryFilterChange,
    clearCategoryListTransition,
} from './category-list-transition.js';
import {
    ansafeUnsavedLeaveHandlers,
    destroyAnsafeUnsavedLeaveGuard,
    registerAnsafeUnsavedLeaveGuard,
} from './unsaved-guard.js';

/**
 * @param {Array<Record<string, unknown>>} videos
 * @param {Array<{ id: string, name: string }>} categories
 * @param {{ title: string, description: string, category_id: string, youtube_url: string }} formInitial
 * @param {boolean} openCreateModal
 */
export function ansafeEducationGallery(videos, categories, formInitial, openCreateModal = false) {
    const emptyForm = {
        title: formInitial?.title ?? '',
        description: formInitial?.description ?? '',
        category_id: formInitial?.category_id ?? categories[0]?.id ?? 'pasien',
        youtube_url: formInitial?.youtube_url ?? '',
    };

    const snapshotState = {
        snapshot: JSON.stringify(emptyForm),
    };

    return {
        videos,
        categories,
        categoryFilter: 'semua',
        listTransitioning: false,
        search: '',
        createModalOpen: Boolean(openCreateModal),
        pendingModalClose: false,
        allowSubmitUnload: false,
        title: emptyForm.title,
        description: emptyForm.description,
        category_id: emptyForm.category_id,
        youtube_url: emptyForm.youtube_url,
        ...ansafeUnsavedLeaveHandlers(),

        filteredVideos() {
            const term = this.search.trim().toLowerCase();

            return this.videos.filter((video) => {
                const matchesCategory =
                    this.categoryFilter === 'semua' || video.category_id === this.categoryFilter;
                const matchesSearch = term === '' || video.title.toLowerCase().includes(term);

                return matchesCategory && matchesSearch;
            });
        },

        categoryName(categoryId) {
            return this.categories.find((category) => category.id === categoryId)?.name ?? categoryId;
        },

        setCategoryFilter(categoryId) {
            applyCategoryFilterChange(this, categoryId);
        },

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

            return this.currentFormSnapshot() !== snapshotState.snapshot;
        },

        resetCreateForm() {
            this.title = emptyForm.title;
            this.description = emptyForm.description;
            this.category_id = emptyForm.category_id;
            this.youtube_url = emptyForm.youtube_url;
            this.allowSubmitUnload = false;
            snapshotState.snapshot = this.currentFormSnapshot();

            const form = this.$refs.createVideoForm;

            if (form !== undefined) {
                form.reset();
            }
        },

        openCreateModal() {
            this.createModalOpen = true;
        },

        closeCreateModal() {
            if (this.isFormDirty()) {
                this.pendingModalClose = true;
                this.leaveModalOpen = true;

                return;
            }

            this.createModalOpen = false;
        },

        confirmUnsavedLeave() {
            if (this.pendingModalClose) {
                this.resetCreateForm();
                this.createModalOpen = false;
                this.pendingModalClose = false;
                this.leaveModalOpen = false;
                this.pendingHref = null;

                return;
            }

            const href = this.pendingHref;

            this.leaveModalOpen = false;
            this.pendingHref = null;

            if (href !== null) {
                window.location.assign(href);
            }
        },

        performUnsavedSave() {
            const form = this.$refs.createVideoForm;

            if (form !== undefined) {
                form.requestSubmit();
            }
        },

        syncBodyScrollLock() {
            const locked = Boolean(this.createModalOpen || this.leaveModalOpen);
            document.body.classList.toggle('overflow-hidden', locked);
        },

        init() {
            registerAnsafeUnsavedLeaveGuard(this, () => this.isFormDirty());

            this.$watch('createModalOpen', () => {
                this.syncBodyScrollLock();
            });

            this.$watch('leaveModalOpen', () => {
                this.syncBodyScrollLock();
            });

            this.syncBodyScrollLock();

            this.$nextTick(() => {
                const form = this.$refs.createVideoForm;

                if (form === undefined) {
                    return;
                }

                form.addEventListener(
                    'submit',
                    () => {
                        this.allowSubmitUnload = true;
                    },
                    { capture: true },
                );
            });
        },

        destroy() {
            clearCategoryListTransition(this);
            destroyAnsafeUnsavedLeaveGuard(this);
            document.body.classList.remove('overflow-hidden');
        },
    };
}
