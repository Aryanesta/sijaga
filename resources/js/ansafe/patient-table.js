import { fetchPaginatedPatientList } from '../hospital/fetch-paginated-patient-list';

/** @type {{ key: string, label: string, headerClass: string, cellClass: string }[]} */
export const ANSAFE_PATIENT_TABLE_COLUMNS = [
    { key: 'no', label: 'No', headerClass: 'ansafe-table-col-compact ansafe-table-cell-fit', cellClass: 'ansafe-table-col-compact ansafe-table-cell-fit' },
    { key: 'name', label: 'Nama Pasien', headerClass: '', cellClass: '' },
    { key: 'medical_record', label: 'No. RM', headerClass: 'ansafe-table-col-compact', cellClass: 'ansafe-table-col-compact tabular-nums' },
    { key: 'age', label: 'Usia', headerClass: 'ansafe-table-col-compact ansafe-table-cell-fit', cellClass: 'ansafe-table-col-compact ansafe-table-cell-fit' },
    { key: 'room_bed', label: 'Kamar/Bed', headerClass: '', cellClass: 'whitespace-nowrap' },
    { key: 'diagnosis', label: 'Diagnosa', headerClass: '', cellClass: '' },
    {
        key: 'family_monitoring',
        label: 'Checklist keluarga',
        headerClass: '',
        cellClass: 'ansafe-table-cell-fit',
    },
    {
        key: 'education_video',
        label: 'Progres video',
        headerClass: '',
        cellClass: 'ansafe-table-cell-fit',
    },
];

const FILTER_LOADING_MS = 200;
const SEARCH_DEBOUNCE_MS = 250;
const perPage = 8;

export function ansafePatientTable(initialPatients, options = {}) {
    const serverListUrl = options.serverListUrl ?? null;

    return {
        patients: initialPatients,
        serverListUrl,
        listMeta: options.listMeta ?? null,
        listLoading: false,
        columns: ANSAFE_PATIENT_TABLE_COLUMNS,
        search: '',
        room: 'Semua Kamar',
        page: 1,
        isLoading: false,
        skeletonRowCount: 5,
        loadingTimer: null,
        searchDebounceTimer: null,

        init() {
            this.$watch('room', () => {
                this.page = 1;
                this.refreshWithLoading();
            });
            this.$watch('search', () => {
                clearTimeout(this.searchDebounceTimer);
                this.searchDebounceTimer = setTimeout(() => {
                    this.page = 1;
                    this.refreshWithLoading();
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
                    room: this.room,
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
            if (this.usesServerList()) {
                this.fetchPatientList();
                return;
            }

            clearTimeout(this.loadingTimer);
            this.isLoading = true;
            this.loadingTimer = setTimeout(() => {
                this.isLoading = false;
            }, FILTER_LOADING_MS);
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
                    patient.bed.toLowerCase().includes(term) ||
                    patient.diagnosis.toLowerCase().includes(term);

                const matchesRoom =
                    this.room === 'Semua Kamar' || patient.room === this.room;

                return matchesSearch && matchesRoom;
            });
        },

        paginatedPatients() {
            if (this.usesServerList()) {
                return this.patients;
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

            const total = this.filteredPatients().length;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 pasien';
            }

            const start = (this.page - 1) * perPage + 1;
            const end = Math.min(this.page * perPage, total);

            return `Menampilkan ${start} - ${end} dari ${total} pasien`;
        },

        resetFilters() {
            this.search = '';
            this.room = 'Semua Kamar';
            this.refreshWithLoading();
        },

        familyMonitoringBadgeClass(patient) {
            const status = patient.family_monitoring_status ?? 'not_started';

            return {
                'from-ansafe-stat-low-from to-ansafe-stat-low-to text-ansafe-stat-low-text border-emerald-300/50':
                    status === 'complete',
                'from-ansafe-stat-medium-from to-ansafe-stat-medium-to text-ansafe-stat-medium-text border-amber-300/50':
                    status === 'in_progress',
                'from-slate-100 to-slate-50 text-rs-text-secondary border-slate-200/80':
                    status === 'not_started',
            };
        },

        familyMonitoringLabel(patient) {
            return patient.family_monitoring_label ?? 'Belum dimulai';
        },

        educationVideoBadgeClass(patient) {
            const status = patient.education_video_status ?? 'not_started';

            return {
                'from-ansafe-stat-low-from to-ansafe-stat-low-to text-ansafe-stat-low-text border-emerald-300/50':
                    status === 'complete',
                'from-ansafe-stat-medium-from to-ansafe-stat-medium-to text-ansafe-stat-medium-text border-amber-300/50':
                    status === 'in_progress',
                'from-slate-100 to-slate-50 text-rs-text-secondary border-slate-200/80':
                    status === 'not_started',
            };
        },

        educationVideoLabel(patient) {
            return patient.education_video_label ?? 'Belum dimulai';
        },

        cellTitle(patient, key) {
            switch (key) {
                case 'name':
                    return patient.name;
                case 'medical_record':
                    return patient.medical_record;
                case 'age':
                    return `${patient.age} th`;
                case 'room_bed':
                    return `${patient.room} / ${patient.bed}`;
                case 'diagnosis':
                    return patient.diagnosis;
                case 'family_monitoring':
                    return this.familyMonitoringLabel(patient);
                case 'education_video':
                    return this.educationVideoLabel(patient);
                default:
                    return '';
            }
        },
    };
}
