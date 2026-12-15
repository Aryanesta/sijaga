import {
    showActionError,
    showInfoAlert,
    showLoadError,
    showSaveError,
    showSaveSuccess,
} from './feedback';
import { portalPasswordCredentialMixin } from './password-credential';

const perPage = 8;

function emptyForm() {
    return {
        id: null,
        slug: null,
        admission_id: null,
        name: '',
        medical_record: '',
        room_bed: '',
        date_of_birth: '',
        gender: 'M',
        diagnosis: '',
        procedure: '',
        phase_status: 'INPATIENT_CARE',
    };
}

function phaseLabel(phaseOptions, value) {
    const found = phaseOptions.find((option) => option.value === value);

    return found ? found.label : value;
}

function genderLabel(genderOptions, value) {
    const found = genderOptions.find((option) => option.value === value);

    return found ? found.label : value;
}

function formatDateId(isoDate) {
    if (!isoDate) {
        return '—';
    }

    const parts = isoDate.split('-');

    if (parts.length !== 3) {
        return isoDate;
    }

    const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));

    return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function episodeDateShort(isoDate) {
    return formatDateId(isoDate);
}

function computeAgeFromDob(isoDate) {
    if (!isoDate) {
        return '—';
    }

    const parts = isoDate.split('-');

    if (parts.length !== 3) {
        return '—';
    }

    const birth = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();

    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age -= 1;
    }

    return age;
}

const DOB_MONTH_OPTIONS = [
    { value: '01', label: 'Januari' },
    { value: '02', label: 'Februari' },
    { value: '03', label: 'Maret' },
    { value: '04', label: 'April' },
    { value: '05', label: 'Mei' },
    { value: '06', label: 'Juni' },
    { value: '07', label: 'Juli' },
    { value: '08', label: 'Agustus' },
    { value: '09', label: 'September' },
    { value: '10', label: 'Oktober' },
    { value: '11', label: 'November' },
    { value: '12', label: 'Desember' },
];

function parseIsoDobParts(isoDate) {
    if (!isoDate) {
        return { day: '', month: '', year: '' };
    }

    const parts = isoDate.split('-');

    if (parts.length !== 3) {
        return { day: '', month: '', year: '' };
    }

    return {
        year: parts[0],
        month: parts[1],
        day: parts[2],
    };
}

function isoDateFromDobParts(day, month, year) {
    if (!day || !month || !year) {
        return '';
    }

    const yyyy = String(year);
    const mm = String(month).padStart(2, '0');
    const dd = String(day).padStart(2, '0');
    const parsed = new Date(Number(yyyy), Number(mm) - 1, Number(dd));

    if (
        parsed.getFullYear() !== Number(yyyy) ||
        parsed.getMonth() !== Number(mm) - 1 ||
        parsed.getDate() !== Number(dd)
    ) {
        return '';
    }

    return `${yyyy}-${mm}-${dd}`;
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function requestError(message, validationBody = null) {
    const error = new Error(message);
    error.validationBody = validationBody;

    return error;
}

export function integrationPatientCrud(
    initialPatients,
    initialAdmissionHistory,
    readmissionCandidates,
    emptyModuleBadges,
    phaseOptions,
    genderOptions,
    api,
    pageMode = 'active',
) {
    return {
        pageMode,
        patients: structuredClone(initialPatients),
        admissionHistory: structuredClone(initialAdmissionHistory),
        readmissionCandidates: structuredClone(readmissionCandidates),
        emptyModuleBadges,
        phaseOptions,
        genderOptions,
        api,
        isSuperAdmin: api.isSuperAdmin === true,
        ...portalPasswordCredentialMixin(api, { entity: 'patient' }),
        loading: false,
        viewTab: 'active',
        search: '',
        historySearch: '',
        page: 1,
        historyPage: 1,
        listMeta: null,
        searchDebounceTimer: null,
        formOpen: false,
        formMode: 'create',
        form: emptyForm(),
        formErrors: {},
        dobDay: '',
        dobMonth: '',
        dobYear: '',
        dobMonthOptions: DOB_MONTH_OPTIONS,
        dischargeOpen: false,
        patientToDischarge: null,
        readmissionOpen: false,
        readmissionSearch: '',
        readmissionSelected: null,

        async refreshList() {
            return this.refreshLists();
        },

        medicalRecordTakenElsewhere(medicalRecord, excludeId = null) {
            const normalized = medicalRecord.toLowerCase();
            const inActive = this.patients.some(
                (patient) =>
                    patient.medical_record.toLowerCase() === normalized &&
                    patient.id !== excludeId,
            );

            if (inActive) {
                return true;
            }

            return this.readmissionCandidates.some(
                (candidate) => candidate.medical_record.toLowerCase() === normalized,
            );
        },

        filteredPatients() {
            return this.patients;
        },

        filteredAdmissionHistory() {
            const term = this.historySearch.trim().toLowerCase();

            return this.admissionHistory.filter((episode) => {
                if (term === '') {
                    return true;
                }

                return (
                    (episode.patient_name ?? '').toLowerCase().includes(term) ||
                    (episode.medical_record ?? '').toLowerCase().includes(term) ||
                    (episode.diagnosis ?? '').toLowerCase().includes(term)
                );
            });
        },

        paginatedPatients() {
            return this.filteredPatients();
        },

        paginatedHistory() {
            const filtered = this.filteredAdmissionHistory();
            const start = (this.historyPage - 1) * perPage;

            return filtered.slice(start, start + perPage);
        },

        totalPages() {
            const total = this.listMeta
                ? Math.max(1, this.listMeta.last_page)
                : Math.max(1, Math.ceil(this.filteredPatients().length / perPage));

            return Array.from({ length: total }, (_, i) => i + 1);
        },

        totalHistoryPages() {
            const total = Math.max(1, Math.ceil(this.filteredAdmissionHistory().length / perPage));

            return Array.from({ length: total }, (_, i) => i + 1);
        },

        rowNumber(index) {
            return (this.page - 1) * perPage + index + 1;
        },

        historyRowNumber(index) {
            return (this.historyPage - 1) * perPage + index + 1;
        },

        paginationSummary() {
            const total = this.listMeta ? this.listMeta.total : this.filteredPatients().length;
            const pageSize = this.listMeta ? this.listMeta.per_page : perPage;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 pasien aktif';
            }

            const start = (this.page - 1) * pageSize + 1;
            const end = Math.min(this.page * pageSize, total);

            return `Menampilkan ${start} - ${end} dari ${total} pasien aktif`;
        },

        historyPaginationSummary() {
            const filtered = this.filteredAdmissionHistory();
            const total = filtered.length;

            if (total === 0) {
                return 'Menampilkan 0 dari 0 episode';
            }

            const start = (this.historyPage - 1) * perPage + 1;
            const end = Math.min(this.historyPage * perPage, total);

            return `Menampilkan ${start} - ${end} dari ${total} episode`;
        },

        activeCount() {
            return this.patients.length;
        },

        historyCount() {
            return this.admissionHistory.length;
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

        carePhaseBadgeClass(phaseStatus) {
            const map = {
                INPATIENT_CARE: 'bg-blue-100 text-blue-900 border-blue-200',
                DISCHARGED: 'bg-rs-success/20 text-rs-accent-dark border-rs-success/40',
            };

            return map[phaseStatus] ?? 'bg-rs-background text-rs-text-secondary border-rs-border';
        },

        displayPhase(phaseStatus) {
            return phaseLabel(this.phaseOptions, phaseStatus);
        },

        displayGender(gender) {
            return genderLabel(this.genderOptions, gender);
        },

        displayDateOfBirth(isoDate) {
            return formatDateId(isoDate);
        },

        setDobPartsFromIso(isoDate) {
            const parts = parseIsoDobParts(isoDate);
            this.dobDay = parts.day;
            this.dobMonth = parts.month;
            this.dobYear = parts.year;
        },

        daysInSelectedBirthMonth() {
            if (!this.dobMonth || !this.dobYear) {
                return 31;
            }

            return new Date(Number(this.dobYear), Number(this.dobMonth), 0).getDate();
        },

        dobDayOptions() {
            const maxDay = this.daysInSelectedBirthMonth();

            return Array.from({ length: maxDay }, (_, index) => String(index + 1).padStart(2, '0'));
        },

        dobYearOptions() {
            const currentYear = new Date().getFullYear();
            const years = [];

            for (let year = currentYear; year >= currentYear - 120; year -= 1) {
                years.push(year);
            }

            return years;
        },

        onDobPartChange() {
            const maxDay = this.daysInSelectedBirthMonth();

            if (this.dobDay && Number(this.dobDay) > maxDay) {
                this.dobDay = String(maxDay).padStart(2, '0');
            }

            this.form.date_of_birth = isoDateFromDobParts(this.dobDay, this.dobMonth, this.dobYear);
        },

        displayAge(patient) {
            if (patient.age != null) {
                return `${patient.age} th`;
            }

            const age = computeAgeFromDob(patient.date_of_birth);

            return age === '—' ? age : `${age} th`;
        },

        formatEpisodePeriod(episode) {
            return `${this.displayDateOfBirth(episode.admitted_at)} – ${this.displayDateOfBirth(episode.closed_at)}`;
        },

        formatEpisodeDateShort(isoDate) {
            return episodeDateShort(isoDate);
        },

        switchTab(tab) {
            this.viewTab = tab;
        },

        async init() {
            await this.refreshLists();
            this.applyHighlightFromQuery();

            this.$watch('page', (value, oldValue) => {
                if (value !== oldValue && this.viewTab === 'active') {
                    this.refreshActivePatients();
                }
            });

            this.$watch('search', () => {
                clearTimeout(this.searchDebounceTimer);
                this.searchDebounceTimer = setTimeout(() => {
                    this.page = 1;
                    this.refreshActivePatients();
                }, 250);
            });
        },

        async refreshActivePatients() {
            if (this.viewTab !== 'active') {
                return;
            }

            this.loading = true;

            try {
                const params = new URLSearchParams({
                    page: String(this.page),
                });

                const term = this.search.trim();

                if (term !== '') {
                    params.set('q', term);
                }

                const active = await this.jsonFetch(`${this.api.active}?${params.toString()}`);
                this.patients = active.data;
                this.listMeta = active.meta;
                const candidates = await this.jsonFetch(this.api.readmissionCandidates);
                this.readmissionCandidates = candidates;
            } catch (error) {
                const message = error instanceof Error ? error.message : 'Gagal memuat data.';
                await showLoadError(message, () => this.refreshActivePatients());
            } finally {
                this.loading = false;
            }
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

        async refreshLists() {
            this.loading = true;

            try {
                if (this.pageMode === 'history') {
                    const [history, candidates] = await Promise.all([
                        this.jsonFetch(this.api.history),
                        this.jsonFetch(this.api.readmissionCandidates),
                    ]);

                    this.admissionHistory = history;
                    this.readmissionCandidates = candidates;
                } else {
                    await this.refreshActivePatients();
                }
            } catch (error) {
                const message = error instanceof Error ? error.message : 'Gagal memuat data.';
                await showLoadError(message, () => this.refreshLists());
            } finally {
                this.loading = false;
            }
        },

        openCreateForm() {
            this.formMode = 'create';
            this.form = emptyForm();
            this.formErrors = {};
            this.setDobPartsFromIso('');
            this.formOpen = true;
        },

        openEditForm(patient) {
            this.formMode = 'edit';
            this.form = {
                id: patient.id,
                slug: patient.slug,
                admission_id: patient.admission_id,
                name: patient.name,
                medical_record: patient.medical_record,
                room_bed: patient.room_bed,
                date_of_birth: patient.date_of_birth,
                gender: patient.gender,
                diagnosis: patient.diagnosis ?? '',
                procedure: patient.procedure ?? '',
                phase_status: patient.phase_status,
            };
            this.formErrors = {};
            this.setDobPartsFromIso(patient.date_of_birth);
            this.formOpen = true;
        },

        closeForm() {
            this.formOpen = false;
            this.formErrors = {};
        },

        validateForm() {
            const errors = {};
            const medicalRecord = this.form.medical_record.trim();

            if (!this.form.name.trim()) {
                errors.name = 'Nama wajib diisi.';
            }

            if (!medicalRecord) {
                errors.medical_record = 'No. RM wajib diisi.';
            } else {
                if (this.medicalRecordTakenElsewhere(medicalRecord, this.form.id)) {
                    errors.medical_record =
                        'No. RM sudah terdaftar. Gunakan nomor unik atau rawat ulang pasien yang sudah ada.';
                }
            }

            if (!this.form.room_bed.trim()) {
                errors.room_bed = 'Kamar wajib diisi.';
            }

            if (!this.dobDay || !this.dobMonth || !this.dobYear) {
                errors.date_of_birth = 'Tanggal lahir wajib diisi.';
            } else {
                this.onDobPartChange();

                if (!this.form.date_of_birth) {
                    errors.date_of_birth = 'Tanggal lahir tidak valid.';
                }
            }

            if (!this.form.gender) {
                errors.gender = 'Gender wajib dipilih.';
            }

            if (!this.form.diagnosis.trim()) {
                errors.diagnosis = 'Diagnosa wajib diisi.';
            }

            if (!this.form.procedure.trim()) {
                errors.procedure = 'Jenis tindakan wajib diisi.';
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
                medical_record: this.form.medical_record.trim(),
                room_bed: this.form.room_bed.trim(),
                date_of_birth: this.form.date_of_birth,
                gender: this.form.gender,
                diagnosis: this.form.diagnosis.trim(),
                procedure: this.form.procedure.trim(),
            };

            try {
                if (this.formMode === 'create') {
                    const created = await this.jsonFetch(this.api.store, {
                        method: 'POST',
                        body: JSON.stringify(body),
                    });

                    await this.refreshLists();
                    this.closeForm();
                    showSaveSuccess({
                        title: 'Pasien berhasil didaftarkan',
                        notices: [
                            `Pasien ${created.name} berhasil didaftarkan.`,
                            `Login portal pasien: No. RM ${created.medical_record} · kata sandi awal: password`,
                        ],
                    });
                    this.search = created.medical_record ?? '';
                    this.page = 1;

                    if (created.slug) {
                        const url = new URL(window.location.href);
                        url.searchParams.set('highlight', created.slug);
                        window.history.replaceState({}, '', url);
                        this.applyHighlightFromQuery();
                    }
                } else {
                    const slug = this.form.slug ?? this.form.id;
                    const updated = await this.jsonFetch(`${this.api.update}/${slug}`, {
                        method: 'PUT',
                        body: JSON.stringify(body),
                    });

                    await this.refreshLists();
                    this.closeForm();
                    showSaveSuccess({
                        title: `Data pasien ${updated.name} berhasil diperbarui.`,
                    });
                }
            } catch (error) {
                showActionError(this, error);
            }
        },

        openDischargeConfirm(patient) {
            this.patientToDischarge = patient;
            this.dischargeOpen = true;
        },

        closeDischargeConfirm() {
            this.dischargeOpen = false;
            this.patientToDischarge = null;
        },

        async confirmDischarge() {
            if (!this.patientToDischarge) {
                return;
            }

            const slug = this.patientToDischarge.slug ?? this.patientToDischarge.id;

            try {
                await this.jsonFetch(`${this.api.discharge}/${slug}/discharge`, {
                    method: 'POST',
                    body: JSON.stringify({}),
                });
                await this.refreshLists();
                this.closeDischargeConfirm();
                showSaveSuccess({ title: 'Pasien berhasil dipulangkan.' });
            } catch (error) {
                showActionError(this, error);
            }
        },

        openReadmission() {
            this.readmissionSearch = '';
            this.readmissionSelected = null;
            this.readmissionOpen = true;
        },

        closeReadmission() {
            this.readmissionOpen = false;
            this.readmissionSearch = '';
            this.readmissionSelected = null;
        },

        filteredReadmissionCandidates() {
            const term = this.readmissionSearch.trim().toLowerCase();

            return this.readmissionCandidates.filter((candidate) => {
                if (term === '') {
                    return true;
                }

                return (
                    candidate.name.toLowerCase().includes(term) ||
                    candidate.medical_record.toLowerCase().includes(term)
                );
            });
        },

        selectReadmissionCandidate(candidate) {
            this.readmissionSelected = candidate;
        },

        async confirmReadmission() {
            if (!this.readmissionSelected) {
                return;
            }

            const slug = this.readmissionSelected.slug;

            try {
                await this.jsonFetch(`${this.api.readmit}/${slug}/readmit`, {
                    method: 'POST',
                    body: JSON.stringify({}),
                });
                await this.refreshLists();
                if (this.pageMode === 'active') {
                    this.page = 1;
                } else {
                    this.historyPage = 1;
                }
                this.closeReadmission();
                showSaveSuccess({ title: 'Rawat ulang berhasil didaftarkan.' });
            } catch (error) {
                showActionError(this, error);
            }
        },

        showDetailStub() {
            showInfoAlert({
                title: 'Detail pasien 360°',
                text: 'Fitur ini (MASTER-02) akan tersedia pada fase berikutnya.',
            });
        },
    };
}
