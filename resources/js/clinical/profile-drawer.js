export function adminProfileDrawer() {
    return {
        profileDrawerOpen: false,

        init() {
            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && this.profileDrawerOpen) {
                    this.closeProfileDrawer();
                }
            });
        },

        openProfileDrawer() {
            this.profileDrawerOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        closeProfileDrawer() {
            this.profileDrawerOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
    };
}
