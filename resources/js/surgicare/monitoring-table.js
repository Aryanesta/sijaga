export function surgicareMonitoringTable(initialRows) {
    const perPage = 8;

    return {
        rows: initialRows,
        search: '',
        page: 1,

        init() {
            this.$watch('search', () => {
                this.page = 1;
            });
        },

        filteredRows() {
            const term = this.search.trim().toLowerCase();

            if (term === '') {
                return this.rows;
            }

            return this.rows.filter((row) => {
                return (
                    row.name.toLowerCase().includes(term) ||
                    String(row.medical_record).includes(term) ||
                    String(row.room_bed ?? '').toLowerCase().includes(term) ||
                    String(row.room ?? '').toLowerCase().includes(term) ||
                    String(row.bed ?? '').toLowerCase().includes(term)
                );
            });
        },

        paginatedRows() {
            const filtered = this.filteredRows();
            const start = (this.page - 1) * perPage;

            return filtered.slice(start, start + perPage);
        },

        totalPages() {
            const total = Math.max(1, Math.ceil(this.filteredRows().length / perPage));

            return Array.from({ length: total }, (_, i) => i + 1);
        },

        rowNumber(index) {
            return (this.page - 1) * perPage + index + 1;
        },

        paginationSummary() {
            const filtered = this.filteredRows();
            const total = filtered.length;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 pasien';
            }

            const start = (this.page - 1) * perPage + 1;
            const end = Math.min(this.page * perPage, total);

            return `Menampilkan ${start} - ${end} dari ${total} pasien`;
        },

        statusTone(label) {
            return label === 'Selesai' ? 'success' : 'warning';
        },

        statusBadgeClass(tone) {
            const map = {
                success: 'bg-rs-success/20 text-rs-accent-dark border-rs-success/40',
                warning: 'bg-rs-warning/20 text-rs-warning border-rs-warning/40',
            };

            return map[tone] ?? map.warning;
        },

        quizSubtitle(row, phase) {
            if (phase === 'pre') {
                return row.pre_op_quiz_score ?? row.pre_op_quiz_at ?? '';
            }

            return row.post_op_quiz_score ?? row.post_op_quiz_at ?? '';
        },
    };
}
