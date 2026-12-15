import { showInfoAlert } from './feedback.js';

export function angsmartLaporanKeperawatan(
    detailsBySlug,
    defaultSlug,
    defaultCurrentNurse,
    lastHandoverBySlug,
    historyRows = [],
    registeredNurses = [],
) {
    return {
        detailsBySlug,
        lastHandoverBySlug,
        historyRows,
        registeredNurses,
        defaultCurrentNurse,
        selectedSlug: defaultSlug ?? '',
        currentNurse: defaultCurrentNurse,
        shift: 'pagi',
        incomingNurse: '',
        message: '',
        drawerOpen: false,
        historyModalOpen: false,
        historyDetail: null,
        submitted: false,

        init() {
            this.$watch('drawerOpen', (open) => {
                this.syncBodyScrollLock();
            });
            this.$watch('historyModalOpen', () => {
                this.syncBodyScrollLock();
            });
        },

        syncBodyScrollLock() {
            const locked = Boolean(this.drawerOpen || this.historyModalOpen);
            document.body.classList.toggle('overflow-hidden', locked);
        },

        get detail() {
            return this.detailsBySlug[this.selectedSlug] ?? {
                diagnosis: '-',
                procedure: '-',
                care_phase_label: '-',
                summary: [],
            };
        },

        get lastHandoverMessage() {
            return this.lastHandoverBySlug[this.selectedSlug] ?? null;
        },

        get incomingNurseOptions() {
            const names = this.registeredNurses ?? [];
            const current = (this.currentNurse ?? '').trim();

            if (names.length <= 1 || current === '') {
                return names;
            }

            return names.filter((name) => name !== current);
        },

        selectPatient(patient) {
            if (!patient?.slug) {
                return;
            }

            this.selectedSlug = patient.slug;
            const url = new URL(window.location.href);
            url.searchParams.set('patient', patient.slug);
            url.searchParams.set('tab', 'handover');
            window.history.replaceState({}, '', url.toString());
        },

        clearPatient() {
            this.selectedSlug = '';
            const url = new URL(window.location.href);
            url.searchParams.delete('patient');
            window.history.replaceState({}, '', url.toString());
        },

        openDrawer() {
            if (!this.selectedSlug) {
                showInfoAlert({
                    title: 'Pilih pasien',
                    text: 'Pilih pasien terlebih dahulu sebelum menambah laporan.',
                });

                return;
            }

            this.currentNurse = this.defaultCurrentNurse;
            this.incomingNurse = '';
            this.drawerOpen = true;
        },

        closeDrawer() {
            this.drawerOpen = false;
        },

        openHistoryDetail(entry) {
            this.historyDetail = entry;
            this.historyModalOpen = true;
        },

        closeHistoryDetail() {
            this.historyModalOpen = false;
            this.historyDetail = null;
        },

        submitHandover(form) {
            if (!this.selectedSlug) {
                showInfoAlert({
                    title: 'Pilih pasien',
                    text: 'Pilih pasien terlebih dahulu.',
                });

                return;
            }

            if (!this.currentNurse.trim()) {
                showInfoAlert({
                    title: 'Lengkapi isian',
                    text: 'Isi perawat saat ini terlebih dahulu.',
                });

                return;
            }

            if (!this.incomingNurse.trim()) {
                showInfoAlert({
                    title: 'Lengkapi isian',
                    text: 'Pilih perawat penerima terlebih dahulu.',
                });

                return;
            }

            if (!this.shift) {
                showInfoAlert({
                    title: 'Lengkapi isian',
                    text: 'Pilih shift terlebih dahulu.',
                });

                return;
            }

            if (!this.message.trim()) {
                this.message = 'Handover shift — '.concat(new Date().toLocaleString('id-ID'));
            }

            form.submit();
        },
    };
}

/** @deprecated Use angsmartLaporanKeperawatan */
export function angsmartHandover(detailsBySlug, defaultSlug) {
    return angsmartLaporanKeperawatan(detailsBySlug, defaultSlug, '', {}, [], []);
}
