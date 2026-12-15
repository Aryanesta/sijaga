import { fetchPaginatedPatientList } from '../hospital/fetch-paginated-patient-list';

export function surgicareDashboardIncompleteTable(initialRows, options = {}) {
    const dataUrl = options.dataUrl ?? null;
    const initialMeta = options.listMeta ?? null;

    return {
        rows: initialRows,
        dataUrl,
        listMeta: initialMeta,
        page: initialMeta?.current_page ?? 1,
        loading: false,

        init() {
            if (!this.dataUrl) {
                return;
            }

            this.$watch('page', (value, oldValue) => {
                if (value !== oldValue) {
                    this.fetchRows();
                }
            });
        },

        async fetchRows() {
            if (!this.dataUrl) {
                return;
            }

            this.loading = true;

            try {
                const payload = await fetchPaginatedPatientList(this.dataUrl, {
                    page: this.page,
                });

                this.rows = payload.data;
                this.listMeta = payload.meta;
            } catch {
                this.rows = [];
            } finally {
                this.loading = false;
            }
        },

        paginatedRows() {
            return this.rows;
        },

        totalPages() {
            const total = Math.max(1, this.listMeta?.last_page ?? 1);

            return Array.from({ length: total }, (_, i) => i + 1);
        },

        rowNumber(index) {
            const perPage = this.listMeta?.per_page ?? this.rows.length;

            return (this.page - 1) * perPage + index + 1;
        },

        paginationSummary() {
            const total = this.listMeta?.total ?? this.rows.length;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 pasien';
            }

            const perPage = this.listMeta?.per_page ?? total;
            const start = (this.page - 1) * perPage + 1;
            const end = Math.min(this.page * perPage, total);

            return `Menampilkan ${start} - ${end} dari ${total} pasien`;
        },

        isEmpty() {
            return (this.listMeta?.total ?? this.rows.length) === 0;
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

        guideWarningLabel(warning) {
            return warning === 'red' || warning === 'emergency' ? 'Guide!' : 'Guide?';
        },

        guideWarningClass(warning) {
            return warning === 'red' || warning === 'emergency'
                ? 'bg-rs-emergency-light text-rs-emergency-dark border-rs-emergency/30'
                : 'bg-rs-warning/20 text-rs-warning border-rs-warning/40';
        },
    };
}
