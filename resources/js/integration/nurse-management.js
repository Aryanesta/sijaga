import { confirmDestructive, parseValidationErrors } from '../clinical/swal-feedback';
import {
    showActionError,
    showLoadError,
    showSaveError,
    showSaveSuccess,
} from './feedback';
import { portalPasswordCredentialMixin } from './password-credential';

const perPage = 8;

function emptyNurseForm() {
    return {
        id: null,
        name: '',
        username: '',
        license_number: '',
        work_unit: '',
    };
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function requestError(message, validationBody = null) {
    const error = new Error(message);
    error.validationBody = validationBody;

    return error;
}

function displayOrDash(value) {
    if (value === null || value === undefined || String(value).trim() === '') {
        return '—';
    }

    return value;
}

export function integrationNurseCrud(initialNurses, api) {
    return {
        nurses: structuredClone(initialNurses),
        api,
        isSuperAdmin: api.isSuperAdmin === true,
        ...portalPasswordCredentialMixin(api, { entity: 'nurse' }),
        loading: false,
        search: '',
        page: 1,
        formOpen: false,
        formMode: 'create',
        form: emptyNurseForm(),
        formErrors: {},

        filteredNurses() {
            const term = this.search.trim().toLowerCase();

            return this.nurses.filter((nurse) => {
                if (term === '') {
                    return true;
                }

                return (
                    (nurse.name ?? '').toLowerCase().includes(term) ||
                    (nurse.username ?? '').toLowerCase().includes(term) ||
                    (nurse.license_number ?? '').toLowerCase().includes(term) ||
                    (nurse.work_unit ?? '').toLowerCase().includes(term)
                );
            });
        },

        paginatedNurses() {
            const filtered = this.filteredNurses();
            const start = (this.page - 1) * perPage;

            return filtered.slice(start, start + perPage);
        },

        totalPages() {
            const total = Math.max(1, Math.ceil(this.filteredNurses().length / perPage));

            return Array.from({ length: total }, (_, i) => i + 1);
        },

        rowNumber(index) {
            return (this.page - 1) * perPage + index + 1;
        },

        paginationSummary() {
            const filtered = this.filteredNurses();
            const total = filtered.length;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 perawat';
            }

            const start = (this.page - 1) * perPage + 1;
            const end = Math.min(this.page * perPage, total);

            return `Menampilkan ${start} - ${end} dari ${total} perawat`;
        },

        displayField(value) {
            return displayOrDash(value);
        },

        async init() {
            await this.refreshList();
            this.applyHighlightFromQuery();
        },

        applyHighlightFromQuery() {
            const params = new URLSearchParams(window.location.search);
            const highlight = params.get('highlight');

            if (!highlight) {
                return;
            }

            this.search = highlight;
            this.page = 1;
        },

        async jsonFetch(url, options = {}) {
            const response = await fetch(url, {
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(options.headers ?? {}),
                },
                ...options,
            });

            if (!response.ok) {
                const body = await response.json().catch(() => ({}));

                if (response.status === 422 && body.errors) {
                    this.formErrors = Object.fromEntries(
                        Object.entries(body.errors).map(([key, messages]) => [key, messages[0]]),
                    );
                }

                throw requestError(body.message ?? 'Permintaan gagal.', body);
            }

            if (response.status === 204) {
                return null;
            }

            return response.json();
        },

        async refreshList() {
            this.loading = true;

            try {
                this.nurses = await this.jsonFetch(this.api.list);
            } catch (error) {
                const message = error instanceof Error ? error.message : 'Gagal memuat data.';
                await showLoadError(message, () => this.refreshList());
            } finally {
                this.loading = false;
            }
        },

        openCreateForm() {
            this.formMode = 'create';
            this.form = emptyNurseForm();
            this.formErrors = {};
            this.formOpen = true;
        },

        openEditForm(nurse) {
            this.formMode = 'edit';
            this.form = {
                id: nurse.id,
                name: nurse.name,
                username: nurse.username,
                license_number: nurse.license_number ?? '',
                work_unit: nurse.work_unit ?? '',
            };
            this.formErrors = {};
            this.formOpen = true;
        },

        closeForm() {
            this.formOpen = false;
            this.formErrors = {};
        },

        validateForm() {
            const errors = {};

            if (!this.form.name.trim()) {
                errors.name = 'Nama wajib diisi.';
            }

            if (this.formMode === 'create') {
                const username = this.form.username.trim();

                if (!username) {
                    errors.username = 'Username (ID login) wajib diisi.';
                } else {
                    const duplicate = this.nurses.some(
                        (nurse) => nurse.username.toLowerCase() === username.toLowerCase(),
                    );

                    if (duplicate) {
                        errors.username = 'Username sudah digunakan.';
                    }
                }
            }

            this.formErrors = errors;

            return Object.keys(errors).length === 0;
        },

        async submitForm() {
            if (!this.validateForm()) {
                showSaveError(Object.values(this.formErrors));

                return;
            }

            const body = {
                name: this.form.name.trim(),
                license_number: this.form.license_number.trim() || null,
                work_unit: this.form.work_unit.trim() || null,
            };

            if (this.formMode === 'create') {
                body.username = this.form.username.trim();
            }

            try {
                if (this.formMode === 'create') {
                    await this.jsonFetch(this.api.store, {
                        method: 'POST',
                        body: JSON.stringify(body),
                    });
                    await this.refreshList();
                    this.closeForm();
                    showSaveSuccess({ title: 'Perawat berhasil ditambahkan.' });
                } else {
                    await this.jsonFetch(`${this.api.update}/${this.form.id}`, {
                        method: 'PUT',
                        body: JSON.stringify(body),
                    });
                    await this.refreshList();
                    this.closeForm();
                    showSaveSuccess({ title: 'Data perawat berhasil diperbarui.' });
                }
            } catch (error) {
                showActionError(this, error);
            }
        },

        async removeNurse(nurse) {
            const confirmed = await confirmDestructive({
                title: 'Hapus data perawat?',
                text: `Hapus akun "${nurse.name}" (${nurse.username})? Tindakan ini tidak dapat dibatalkan.`,
                confirmText: 'Ya, hapus',
            });

            if (!confirmed) {
                return;
            }

            try {
                await this.jsonFetch(`${this.api.destroy}/${nurse.id}`, {
                    method: 'DELETE',
                });
                await this.refreshList();
                showSaveSuccess({ title: 'Data perawat berhasil dihapus.' });
            } catch (error) {
                const body = error instanceof Error ? error.validationBody : null;

                if (body) {
                    showSaveError(parseValidationErrors(body));

                    return;
                }

                showSaveError('Gagal menghapus data perawat. Periksa koneksi lalu coba lagi.');
            }
        },
    };
}
