import { showSaveError, showSaveSuccess } from './feedback';

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

async function refreshCredentialLists(component) {
    if (typeof component.refreshLists === 'function') {
        await component.refreshLists();
    } else if (typeof component.refreshList === 'function') {
        await component.refreshList();
    }
}

export function passwordCredentialBadgeClass(tone) {
    const map = {
        success: 'bg-emerald-50 text-emerald-800 border-emerald-200',
        warning: 'bg-amber-50 text-amber-800 border-amber-200',
        danger: 'bg-orange-50 text-orange-800 border-orange-200',
        info: 'bg-sky-50 text-sky-800 border-sky-200',
    };

    return map[tone] ?? map.warning;
}

export function portalPasswordCredentialMixin(api, { entity = 'nurse' } = {}) {
    return {
        credentialModalOpen: false,
        credentialDetail: null,
        credentialModalLoading: false,

        passwordCredentialBadgeClass(tone) {
            return passwordCredentialBadgeClass(tone);
        },

        openPasswordCredentialModal(row) {
            this.credentialDetail = { ...row };
            this.credentialModalOpen = true;
        },

        closePasswordCredentialModal() {
            this.credentialModalOpen = false;
            this.credentialDetail = null;
        },

        credentialMainListUrl() {
            const key = this.credentialDetail?.highlight_key ?? this.credentialDetail?.username ?? '';

            if (!api.mainIndex) {
                return '#';
            }

            return key ? `${api.mainIndex}?highlight=${encodeURIComponent(key)}` : api.mainIndex;
        },

        async forcePasswordCredentialReset() {
            if (!this.credentialDetail || !api.forcePasswordResetBase) {
                return;
            }

            this.credentialModalLoading = true;

            try {
                let url;

                if (entity === 'patient') {
                    url = `${api.forcePasswordResetBase}/${this.credentialDetail.patient_slug}/portal-user/force-password-reset`;
                } else {
                    const userId = this.credentialDetail.portal_user_id ?? this.credentialDetail.id;
                    url = `${api.forcePasswordResetBase}/${userId}/force-password-reset`;
                }

                await this.credentialJsonFetch(url, { method: 'POST' });
                await refreshCredentialLists(this);
                this.closePasswordCredentialModal();
                showSaveSuccess({ title: 'Kata sandi portal direset ke default.' });
            } catch (error) {
                const message = error instanceof Error ? error.message : 'Gagal meminta reset.';
                showSaveError(message);
            } finally {
                this.credentialModalLoading = false;
            }
        },

        async resolvePasswordCredentialTicket() {
            if (!this.credentialDetail?.open_ticket_id || !api.resolveTicketBase) {
                return;
            }

            this.credentialModalLoading = true;

            try {
                const userId = this.credentialDetail.portal_user_id ?? this.credentialDetail.id;
                const ticketId = this.credentialDetail.open_ticket_id;
                let url;

                if (entity === 'patient') {
                    url = `${api.resolveTicketBase}/${this.credentialDetail.patient_slug}/portal-user/password-tickets/${ticketId}/resolve`;
                } else {
                    url = `${api.resolveTicketBase}/${userId}/password-tickets/${ticketId}/resolve`;
                }

                const updated = await this.credentialJsonFetch(url, { method: 'POST' });
                this.credentialDetail = { ...this.credentialDetail, ...updated };
                await refreshCredentialLists(this);
                showSaveSuccess({ title: 'Tiket kata sandi diselesaikan.' });
            } catch (error) {
                const message = error instanceof Error ? error.message : 'Gagal menyelesaikan tiket.';
                showSaveError(message);
            } finally {
                this.credentialModalLoading = false;
            }
        },

        async credentialJsonFetch(url, options = {}) {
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
                throw new Error(body.message ?? 'Permintaan gagal.');
            }

            return response.json();
        },
    };
}

export function integrationPasswordAttention(initialRows, api) {
    return {
        rows: structuredClone(initialRows),
        api,
        isSuperAdmin: api.isSuperAdmin === true,
        loading: false,
        loadError: null,
        ...portalPasswordCredentialMixin(api, { entity: api.entity ?? 'nurse' }),

        async init() {
            await this.refreshList();
        },

        async refreshList() {
            this.loading = true;
            this.loadError = null;

            try {
                this.rows = await this.credentialJsonFetch(this.api.list);
            } catch (error) {
                this.loadError = error instanceof Error ? error.message : 'Gagal memuat data.';
            } finally {
                this.loading = false;
            }
        },

        passwordCredentialBadgeClass(tone) {
            return passwordCredentialBadgeClass(tone);
        },
    };
}
