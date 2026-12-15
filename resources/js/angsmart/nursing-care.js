import { confirmDestructive, parseValidationErrors, showLoadError, showSaveError, showSaveSuccess } from './feedback.js';

/**
 * @param {Array<{ id: string, name: string, status: string }>} initialActions
 * @param {{ updateUrlTemplate: string, destroyUrlTemplate: string }} options
 */
export function angsmartNursingCareActionList(initialActions, options = {}) {
    const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    return {
        actions: initialActions ?? [],
        updateUrlTemplate: options.updateUrlTemplate ?? '',
        destroyUrlTemplate: options.destroyUrlTemplate ?? '',

        updateUrl(id) {
            return this.updateUrlTemplate.replace('__ID__', String(id));
        },

        destroyUrl(id) {
            return this.destroyUrlTemplate.replace('__ID__', String(id));
        },

        refreshPanel() {
            window.dispatchEvent(
                new CustomEvent('angsmart-nursing-care-panel-refresh', {
                    detail: { tab: 'input' },
                }),
            );
        },

        async updateStatus(action, event) {
            const select = event.target;
            const previousStatus = action.status;
            const newStatus = select.value;

            if (newStatus === previousStatus) {
                return;
            }

            try {
                const response = await fetch(this.updateUrl(action.id), {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ status: newStatus }),
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    select.value = previousStatus;
                    showSaveError(parseValidationErrors(data));

                    return;
                }

                if (data.action) {
                    action.status = data.action.status;
                } else {
                    action.status = newStatus;
                }

                select.value = action.status;

                showSaveSuccess({
                    title: data.message ?? 'Status tindakan diperbarui.',
                });

                this.refreshPanel();
            } catch {
                select.value = previousStatus;
                showSaveError('Gagal memperbarui status. Periksa koneksi internet lalu coba lagi.');
            }
        },

        async remove(action) {
            const confirmed = await confirmDestructive({
                title: 'Hapus tindakan?',
                text: `Hapus "${action.name}" dari daftar? Hanya entri terbaru untuk tindakan ini yang dihapus; riwayat lama tetap tersimpan.`,
            });

            if (!confirmed) {
                return;
            }

            try {
                const response = await fetch(this.destroyUrl(action.id), {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    showSaveError(parseValidationErrors(data));

                    return;
                }

                showSaveSuccess({
                    title: data.message ?? 'Tindakan dihapus dari daftar.',
                });

                this.refreshPanel();
            } catch {
                showSaveError('Gagal menghapus. Periksa koneksi internet lalu coba lagi.');
            }
        },
    };
}

export function angsmartNursingCareForm(initialActionType = '') {
    return {
        actionType: initialActionType,
        actionDate: '2026-09-23',
        shift: 'pagi',
        status: 'selesai',
        notes: '',
        saved: false,

        save() {
            this.saved = true;
        },
    };
}

/**
 * @param {string} room
 * @param {string} bed
 */
export function formatRoomBedLabel(room, bed) {
    const normalizedRoom = String(room ?? '').trim();
    const normalizedBed = String(bed ?? '').trim();
    const roomMissing = normalizedRoom === '' || normalizedRoom === '—';
    const bedMissing = normalizedBed === '' || normalizedBed === '—';

    if (roomMissing && bedMissing) {
        return '—';
    }

    if (roomMissing) {
        return `Bed ${normalizedBed}`;
    }

    if (bedMissing) {
        return `Kamar ${normalizedRoom}`;
    }

    return `Kamar ${normalizedRoom} · Bed ${normalizedBed}`;
}

/**
 * @param {Array<{ slug: string, name: string, medical_record: string, room: string, bed: string }>} patients
 */
export function angsmartPatientSearchSelect(patients, selectedSlug) {
    return {
        patients,
        selectedSlug: selectedSlug ?? '',
        query: '',
        open: false,

        init() {
            const selected = this.findPatient(this.selectedSlug);
            if (selected) {
                this.query = this.labelFor(selected);
            }

            window.addEventListener('angsmart-nursing-care-picker-sync', (event) => {
                this.selectedSlug = event.detail?.slug ?? '';
            });

            this.$watch('selectedSlug', (slug) => {
                const patient = this.findPatient(slug);
                if (patient) {
                    this.query = this.labelFor(patient);
                } else if (slug === '') {
                    this.query = '';
                }
            });
        },

        findPatient(slug) {
            if (!slug) {
                return null;
            }

            return this.patients.find((patient) => patient.slug === slug) ?? null;
        },

        labelFor(patient) {
            const roomBed = formatRoomBedLabel(patient.room, patient.bed);

            return `${patient.name} (No. RM ${patient.medical_record}) — ${roomBed}`;
        },

        filteredPatients() {
            const needle = this.query.trim().toLowerCase();
            if (needle === '') {
                return this.patients;
            }

            return this.patients.filter((patient) => {
                const roomBed = formatRoomBedLabel(patient.room, patient.bed);
                const haystack =
                    `${patient.name} ${patient.medical_record} ${patient.room ?? ''} ${patient.bed} ${roomBed}`.toLowerCase();

                return haystack.includes(needle);
            });
        },

        select(patient) {
            this.open = false;
            this.selectedSlug = patient.slug;
            this.query = this.labelFor(patient);
            this.$dispatch('angsmart-nursing-care-select', patient);
        },

        clear() {
            this.open = false;

            if (this.selectedSlug) {
                this.selectedSlug = '';
                window.dispatchEvent(new CustomEvent('angsmart-nursing-care-clear'));

                return;
            }

            this.query = '';
        },

        onInput() {
            this.open = true;
        },

        onFocus() {
            this.open = true;
        },
    };
}

/**
 * @param {Array<{ slug: string }>} patients
 */
export function angsmartNursingCarePage(
    patients,
    initialSlug,
    initialPanelHtml,
    panelUrlTemplate,
    initialTab,
) {
    return {
        patients,
        selectedSlug: initialSlug ?? '',
        activeTab: initialTab ?? 'input',
        loading: false,
        loadError: '',
        panelUrlTemplate,

        init() {
            window.addEventListener('angsmart-nursing-care-panel-refresh', (event) => {
                if (!this.selectedSlug) {
                    return;
                }

                const tab = event.detail?.tab ?? 'input';
                this.loadPanel(this.selectedSlug, tab);
            });

            if (initialPanelHtml) {
                this.mountPanel(initialPanelHtml);
            } else if (this.selectedSlug) {
                this.loadPanel(this.selectedSlug, this.activeTab);
            }
        },

        panelUrlFor(slug, tab) {
            const base = this.panelUrlTemplate.replace('__SLUG__', encodeURIComponent(slug));
            const tabName = tab ?? this.activeTab ?? 'input';

            return `${base}?tab=${encodeURIComponent(tabName)}`;
        },

        syncPicker(slug) {
            window.dispatchEvent(
                new CustomEvent('angsmart-nursing-care-picker-sync', {
                    detail: { slug },
                }),
            );
        },

        mountPanel(html) {
            const panel = this.$refs.patientPanel;
            panel.innerHTML = html;
            this.$nextTick(() => {
                if (window.Alpine) {
                    window.Alpine.initTree(panel);
                }
            });
        },

        clearPanel() {
            this.$refs.patientPanel.innerHTML = '';
        },

        async loadPanel(slug, tab) {
            this.loading = true;
            this.loadError = '';

            try {
                const response = await fetch(this.panelUrlFor(slug, tab), {
                    headers: {
                        Accept: 'text/html',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    console.error('Gagal memuat panel asuhan keperawatan:', response.status);
                    const message = 'Gagal memuat data pasien. Coba lagi atau muat ulang halaman.';
                    this.loadError = message;
                    await showLoadError(message, () => this.loadPanel(slug, tab));

                    return;
                }

                this.mountPanel(await response.text());
                this.loadError = '';
            } catch (error) {
                console.error('Gagal memuat panel asuhan keperawatan:', error);
                const message = 'Gagal memuat data pasien. Periksa koneksi lalu coba lagi.';
                this.loadError = message;
                await showLoadError(message, () => this.loadPanel(slug, tab));
            } finally {
                this.loading = false;
            }
        },

        selectPatient(patient) {
            if (!patient?.slug) {
                return;
            }

            const slug = patient.slug;
            const panelEmpty = !this.$refs.patientPanel?.innerHTML?.trim();

            if (slug === this.selectedSlug && !panelEmpty) {
                return;
            }

            this.selectedSlug = slug;
            this.syncPicker(slug);
            this.loadPanel(slug);

            const indexUrl = new URL(window.location.origin + '/apps/angsmart/nursing-care');
            window.history.replaceState({}, '', indexUrl.toString());
        },

        clearPatient() {
            this.selectedSlug = '';
            this.loadError = '';
            this.syncPicker('');
            this.clearPanel();

            const indexUrl = new URL(window.location.origin + '/apps/angsmart/nursing-care');
            window.history.replaceState({}, '', indexUrl.toString());
        },
    };
}
