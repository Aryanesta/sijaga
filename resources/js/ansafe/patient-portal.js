import { applyCategoryFilterChange } from './category-list-transition.js';

export function ansafePatientPortal(videos, understoodIds, categoryNames, categories = []) {
    const understood = new Set(understoodIds ?? []);

    return {
        videos,
        categories: categories ?? [],
        categoryNames: categoryNames ?? {},
        searchQuery: '',
        categoryFilter: 'all',
        listTransitioning: false,
        drawerOpen: false,
        activeVideo: null,
        understood,

        filteredVideos() {
            const query = this.searchQuery.trim().toLowerCase();

            return this.videos.filter((video) => {
                if (this.categoryFilter !== 'all' && video.category_id !== this.categoryFilter) {
                    return false;
                }

                if (query === '') {
                    return true;
                }

                const title = (video.title ?? '').toLowerCase();
                const category = (this.categoryNames[video.category_id] ?? '').toLowerCase();

                return title.includes(query) || category.includes(query);
            });
        },

        setCategoryFilter(categoryId) {
            applyCategoryFilterChange(this, categoryId);
        },

        openDrawer(video) {
            this.activeVideo = video;
            this.drawerOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        closeDrawer() {
            this.drawerOpen = false;
            this.activeVideo = null;
            document.body.classList.remove('overflow-hidden');
        },

        isUnderstood(videoId) {
            if (this.understood.has(videoId)) {
                return true;
            }

            const prefix = `${videoId}:`;

            return [...this.understood].some((key) => key.startsWith(prefix));
        },

        categoryLabel(categoryId) {
            return this.categoryNames[categoryId] ?? categoryId;
        },
    };
}
