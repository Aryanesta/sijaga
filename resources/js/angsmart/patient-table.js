import { fetchPaginatedPatientList } from '../hospital/fetch-paginated-patient-list';

/** @type {{ key: string, label: string, headerClass: string, cellClass: string }[]} */
export const ANGSMART_PATIENT_TABLE_COLUMNS = [
    { key: 'no', label: 'No', headerClass: 'angsmart-table-col-compact angsmart-table-cell-fit', cellClass: 'angsmart-table-col-compact angsmart-table-cell-fit' },
    { key: 'name', label: 'Nama Pasien', headerClass: '', cellClass: '' },
    { key: 'medical_record', label: 'No. RM', headerClass: 'angsmart-table-col-compact', cellClass: 'angsmart-table-col-compact tabular-nums' },
    { key: 'age', label: 'Usia', headerClass: 'angsmart-table-col-compact angsmart-table-cell-fit', cellClass: 'angsmart-table-col-compact angsmart-table-cell-fit' },
    { key: 'room_bed', label: 'Kamar/Bed', headerClass: '', cellClass: 'whitespace-nowrap' },
    { key: 'diagnosis', label: 'Diagnosa', headerClass: '', cellClass: '' },
    { key: 'care_status', label: 'Status Asuhan', headerClass: 'angsmart-table-cell-fit', cellClass: 'angsmart-table-cell-fit' },
    { key: 'action', label: 'Aksi', headerClass: 'angsmart-table-cell-fit', cellClass: 'angsmart-table-cell-fit' },
];

const FILTER_LOADING_MS = 200;
const SEARCH_DEBOUNCE_MS = 250;

/** @type {Record<string, { label: string, badgeClass: string }>} */
export const ANGSMART_CARE_STATUS_BADGES = {
    selesai: {
        label: 'Tindakan Selesai',
        badgeClass: 'bg-rs-success/20 text-rs-accent-dark border-rs-success/40',
    },
    dalam_asuhan: {
        label: 'Dalam Asuhan',
        badgeClass: 'bg-rs-warning/20 text-rs-warning border-rs-warning/40',
    },
    menunggu_tindakan: {
        label: 'Menunggu Tindakan',
        badgeClass: 'bg-rs-emergency-light text-rs-emergency-dark border-rs-emergency/30',
    },
};

export function angsmartPatientTable(initialPatients, options = {}) {
    const perPage = 8;
    const serverListUrl = options.serverListUrl ?? null;

    return {
        patients: initialPatients,
        serverListUrl,
        listMeta: options.listMeta ?? null,
        listLoading: false,
        columns: ANGSMART_PATIENT_TABLE_COLUMNS,
        search: '',
        careStatus: 'Semua status',
        page: 1,
        isLoading: false,
        skeletonRowCount: 5,
        loadingTimer: null,
        searchDebounceTimer: null,

        init() {
            this.$watch('careStatus', () => {
                if (!this.usesServerList()) {
                    this.refreshWithLoading();
                }
            });
            this.$watch('search', () => {
                clearTimeout(this.searchDebounceTimer);
                this.searchDebounceTimer = setTimeout(() => {
                    this.page = 1;
                    if (this.usesServerList()) {
                        this.fetchPatientList();
                    } else {
                        this.refreshWithLoading();
                    }
                }, SEARCH_DEBOUNCE_MS);
            });

            if (this.usesServerList()) {
                this.$watch('page', (value, oldValue) => {
                    if (value !== oldValue) {
                        this.fetchPatientList();
                    }
                });
            }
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
                });

                this.patients = payload.data;
                this.listMeta = payload.meta;
            } catch {
                this.patients = [];
            } finally {
                this.listLoading = false;
            }
        },

        refreshWithLoading() {
            clearTimeout(this.loadingTimer);
            this.isLoading = true;
            this.page = 1;
            this.loadingTimer = setTimeout(() => {
                this.isLoading = false;
            }, FILTER_LOADING_MS);
        },

        filteredPatients() {
            const term = this.search.trim().toLowerCase();

            return this.patients.filter((patient) => {
                const matchesSearch =
                    this.usesServerList() ||
                    term === '' ||
                    patient.name.toLowerCase().includes(term) ||
                    patient.medical_record.includes(term) ||
                    String(patient.room ?? '').toLowerCase().includes(term) ||
                    String(patient.bed).toLowerCase().includes(term) ||
                    patient.diagnosis.toLowerCase().includes(term);

                const matchesStatus =
                    this.careStatus === 'Semua status' ||
                    (this.careStatus === 'Tindakan Selesai' && patient.care_status === 'selesai') ||
                    (this.careStatus === 'Dalam Asuhan' && patient.care_status === 'dalam_asuhan') ||
                    (this.careStatus === 'Menunggu Tindakan' && patient.care_status === 'menunggu_tindakan');

                return matchesSearch && matchesStatus;
            });
        },

        paginatedPatients() {
            if (this.usesServerList()) {
                return this.filteredPatients();
            }

            const filtered = this.filteredPatients();
            const start = (this.page - 1) * perPage;

            return filtered.slice(start, start + perPage);
        },

        totalPages() {
            if (this.usesServerList() && this.listMeta) {
                const total = Math.max(1, this.listMeta.last_page);

                return Array.from({ length: total }, (_, i) => i + 1);
            }

            const total = Math.max(1, Math.ceil(this.filteredPatients().length / perPage));

            return Array.from({ length: total }, (_, i) => i + 1);
        },

        rowNumber(index) {
            const pageSize = this.usesServerList() && this.listMeta
                ? this.listMeta.per_page
                : perPage;

            return (this.page - 1) * pageSize + index + 1;
        },

        paginationSummary() {
            if (this.usesServerList() && this.listMeta) {
                const total = this.listMeta.total;

                if (total === 0) {
                    return 'Menampilkan 0 dari 0 pasien';
                }

                const pageSize = this.listMeta.per_page;
                const start = (this.page - 1) * pageSize + 1;
                const end = Math.min(this.page * pageSize, total);

                return `Menampilkan ${start} - ${end} dari ${total} pasien`;
            }

            const filtered = this.filteredPatients();
            const total = filtered.length;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 pasien';
            }

            const start = (this.page - 1) * perPage + 1;
            const end = Math.min(this.page * perPage, total);

            return `Menampilkan ${start} - ${end} dari ${total} pasien`;
        },

        cellTitle(patient, field) {
            if (field === 'age') {
                return `${patient.age} th`;
            }
            if (field === 'bed') {
                return String(patient.bed);
            }
            if (field === 'room_bed') {
                return `${patient.room} / ${patient.bed}`;
            }

            const value = patient[field];

            return value === null || value === undefined ? '' : String(value);
        },

        careStatusBadge(patient) {
            return (
                ANGSMART_CARE_STATUS_BADGES[patient.care_status] ??
                ANGSMART_CARE_STATUS_BADGES.menunggu_tindakan
            );
        },

        resetFilters() {
            this.search = '';
            this.careStatus = 'Semua status';
            this.refreshWithLoading();
        },
    };
}
