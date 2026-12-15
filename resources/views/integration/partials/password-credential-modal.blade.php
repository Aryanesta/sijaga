<div
    x-show="credentialModalOpen"
    x-cloak
    class="fixed inset-0 z-[60] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="absolute inset-0 bg-black/40" @click="closePasswordCredentialModal()"></div>
    <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl" @click.stop>
        <template x-if="credentialDetail">
            <div>
                <h2 class="text-lg font-semibold text-slate-900" x-text="credentialDetail.password_credential_label + ' — ' + credentialDetail.name"></h2>
                <p class="mt-2 text-sm text-rs-text-secondary" x-text="credentialDetail.password_credential_explanation"></p>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-rs-text-secondary">Username</dt>
                        <dd class="font-medium text-slate-900" x-text="credentialDetail.username ?? '—'"></dd>
                    </div>
                    <template x-if="credentialDetail.open_ticket_reference">
                        <div class="flex justify-between gap-4">
                            <dt class="text-rs-text-secondary">No. tiket</dt>
                            <dd class="font-mono text-xs font-semibold" x-text="credentialDetail.open_ticket_reference"></dd>
                        </div>
                    </template>
                </dl>
                <div class="mt-6 flex flex-col gap-2">
                    <a
                        :href="credentialMainListUrl()"
                        class="mdp-btn-primary inline-flex justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-center"
                    >
                        Buka di daftar
                    </a>
                    <button
                        type="button"
                        x-show="isSuperAdmin && credentialDetail.can_force_password_reset"
                        class="rounded-xl border border-mdp-brand px-4 py-2.5 text-sm font-semibold text-mdp-brand hover:bg-purple-50"
                        :disabled="credentialModalLoading"
                        @click="forcePasswordCredentialReset()"
                    >
                        Minta reset kata sandi
                    </button>
                    <button
                        type="button"
                        x-show="isSuperAdmin && credentialDetail.open_ticket_id"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        :disabled="credentialModalLoading"
                        @click="resolvePasswordCredentialTicket()"
                    >
                        Tandai tiket selesai
                    </button>
                    <button
                        type="button"
                        class="rounded-xl px-4 py-2 text-sm text-rs-text-secondary hover:bg-slate-50"
                        @click="closePasswordCredentialModal()"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
