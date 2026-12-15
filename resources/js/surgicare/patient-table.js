import { fetchPaginatedPatientList } from '../hospital/fetch-paginated-patient-list';

const CLIENT_PER_PAGE = 8;

export function surgicarePatientTable(initialPatients, options = {}) {
    const serverListUrl = options.serverListUrl ?? null;
    const initialMeta = options.listMeta ?? null;

    return {
        patients: initialPatients,
        serverListUrl,
        listMeta: initialMeta,
        listLoading: false,
        search: '',
        phase: 'Semua Status',
        page: 1,
        searchDebounceTimer: null,

        init() {
            if (!this.serverListUrl) {
                return;
            }

            this.$watch('phase', () => {
                this.page = 1;
                this.fetchPatientList();
            });

            this.$watch('search', () => {
                clearTimeout(this.searchDebounceTimer);
                this.searchDebounceTimer = setTimeout(() => {
                    this.page = 1;
                    this.fetchPatientList();
                }, 250);
            });

            this.$watch('page', (value, oldValue) => {
                if (value !== oldValue) {
                    this.fetchPatientList();
                }
            });
        },

        usesServerList() {
            return this.serverListUrl !== null && this.serverListUrl !== '';
        },

        async fetchPatientList() {
            if (!this.usesServerList()) {
                return;
            }

            this.listLoading = true;

            try {
                const payload = await fetchPaginatedPatientList(this.serverListUrl, {
                    page: this.page,
                    q: this.search.trim(),
                    phase: this.phase,
                });

                this.patients = payload.data;
                this.listMeta = payload.meta;
            } catch {
                this.patients = [];
            } finally {
                this.listLoading = false;
            }
        },

        filteredPatients() {
            if (this.usesServerList()) {
                return this.patients;
            }

            const term = this.search.trim().toLowerCase();

            return this.patients.filter((patient) => {
                const matchesSearch =
                    term === '' ||
                    patient.name.toLowerCase().includes(term) ||
                    patient.medical_record.includes(term) ||
                    String(patient.room ?? '').toLowerCase().includes(term) ||
                    String(patient.bed ?? '').toLowerCase().includes(term) ||
                    String(patient.room_bed ?? '').toLowerCase().includes(term) ||
                    patient.diagnosis.toLowerCase().includes(term) ||
                    patient.procedure.toLowerCase().includes(term);

                const matchesPhase =
                    this.phase === 'Semua Status' ||
                    patient.care_phase_label === this.phase;

                return matchesSearch && matchesPhase;
            });
        },

        paginatedPatients() {
            if (this.usesServerList()) {
                return this.patients;
            }

            const filtered = this.filteredPatients();
            const start = (this.page - 1) * CLIENT_PER_PAGE;

            return filtered.slice(start, start + CLIENT_PER_PAGE);
        },

        totalPages() {
            if (this.usesServerList() && this.listMeta) {
                const total = Math.max(1, this.listMeta.last_page);

                return Array.from({ length: total }, (_, i) => i + 1);
            }

            const total = Math.max(1, Math.ceil(this.filteredPatients().length / CLIENT_PER_PAGE));

            return Array.from({ length: total }, (_, i) => i + 1);
        },

        rowNumber(index) {
            const perPage = this.usesServerList() && this.listMeta
                ? this.listMeta.per_page
                : CLIENT_PER_PAGE;

            return (this.page - 1) * perPage + index + 1;
        },

        paginationSummary() {
            if (this.usesServerList() && this.listMeta) {
                const total = this.listMeta.total;

                if (total === 0) {
                    return 'Menampilkan 0 dari 0 pasien';
                }

                const perPage = this.listMeta.per_page;
                const start = (this.page - 1) * perPage + 1;
                const end = Math.min(this.page * perPage, total);

                return `Menampilkan ${start} - ${end} dari ${total} pasien`;
            }

            const filtered = this.filteredPatients();
            const total = filtered.length;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 pasien';
            }

            const start = (this.page - 1) * CLIENT_PER_PAGE + 1;
            const end = Math.min(this.page * CLIENT_PER_PAGE, total);

            return `Menampilkan ${start} - ${end} dari ${total} pasien`;
        },

        statusBadgeClass(tone) {
            const map = {
                success: 'bg-rs-success/20 text-rs-accent-dark border-rs-success/40',
                warning: 'bg-rs-warning/20 text-rs-warning border-rs-warning/40',
                info: 'bg-rs-primary-light/40 text-rs-primary-dark border-rs-primary/30',
                emergency: 'bg-rs-emergency-light text-rs-emergency-dark border-rs-emergency/30',
            };

            return map[tone] ?? map.info;
        },

        carePhaseBadgeClass(carePhase) {
            const map = {
                INPATIENT_CARE: 'bg-surgicare-brand-pale/50 text-surgicare-brand-dark border-surgicare-brand-light/40',
                DISCHARGED: 'bg-rs-success/20 text-rs-accent-dark border-rs-success/40',
            };

            return map[carePhase] ?? 'bg-rs-background text-rs-text-secondary border-rs-border';
        },
    };
}
