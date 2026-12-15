<template x-teleport="body">
    <div
        x-show="historyModalOpen"
        x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-label="Detail riwayat handover"
    >
        <button
            type="button"
            class="absolute inset-0 bg-black/40"
            @click="closeHistoryDetail()"
            aria-label="Tutup"
        ></button>

        <div
            class="relative flex max-h-[min(90vh,40rem)] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-rs-border bg-rs-surface shadow-xl"
            @click.stop
        >
            <div class="flex items-center justify-between border-b border-rs-border px-5 py-4 shrink-0">
                <h2 class="text-lg font-bold text-rs-text-primary">Detail handover</h2>
                <button
                    type="button"
                    class="rounded-lg p-2 text-rs-text-secondary hover:bg-rs-background"
                    @click="closeHistoryDetail()"
                    aria-label="Tutup"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4 text-sm" x-show="historyDetail">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-3">
                    <div>
                        <dt class="text-rs-text-secondary">Pasien</dt>
                        <dd class="font-medium text-rs-text-primary" x-text="historyDetail?.patient_name"></dd>
                    </div>
                    <div>
                        <dt class="text-rs-text-secondary">Shift</dt>
                        <dd class="font-medium" x-text="historyDetail?.shift"></dd>
                    </div>
                    <div>
                        <dt class="text-rs-text-secondary">Dikunci</dt>
                        <dd class="font-medium" x-text="historyDetail?.locked_at"></dd>
                    </div>
                    <div>
                        <dt class="text-rs-text-secondary">Status</dt>
                        <dd class="font-medium" x-text="historyDetail?.status_label"></dd>
                    </div>
                </dl>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center rounded-xl border border-rs-border/80 bg-white/50 px-4 py-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-rs-text-secondary mb-0.5">Perawat sebelumnya</p>
                        <p class="font-medium text-rs-text-primary" x-text="historyDetail?.previous_nurse"></p>
                    </div>
                    <div class="flex shrink-0 justify-center text-rs-text-secondary" aria-hidden="true">
                        <svg class="h-5 w-5 rotate-90 sm:rotate-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-rs-text-secondary mb-0.5">Perawat penerima</p>
                        <p class="font-medium text-rs-text-primary" x-text="historyDetail?.incoming_nurse"></p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="rounded-xl border border-rs-border/80 bg-white/50 px-4 py-3">
                        <h3 class="font-semibold text-rs-text-primary mb-2">Pesan sebelumnya</h3>
                        <p
                            class="text-rs-text-secondary leading-relaxed"
                            x-text="historyDetail?.report_previous ? historyDetail.report_previous : 'Tidak ada pesan sebelumnya.'"
                        ></p>
                    </div>
                    <div class="rounded-xl border border-rs-border/80 bg-white/50 px-4 py-3">
                        <h3 class="font-semibold text-rs-text-primary mb-2">Pesan sekarang</h3>
                        <p class="text-rs-text-secondary leading-relaxed" x-text="historyDetail?.report_full"></p>
                    </div>
                </div>

                <div x-show="historyDetail?.care_summary?.length">
                    <h3 class="font-semibold text-rs-text-primary mb-2">Rangkuman asuhan</h3>
                    <ul class="space-y-1.5">
                        <template x-for="(line, index) in historyDetail?.care_summary ?? []" :key="index">
                            <li class="flex items-start gap-2 text-rs-text-secondary">
                                <span class="text-rs-success mt-0.5" aria-hidden="true">✓</span>
                                <span x-text="line"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <div class="shrink-0 border-t border-rs-border px-5 py-3 flex justify-end">
                <button
                    type="button"
                    @click="closeHistoryDetail()"
                    class="rounded-xl border border-rs-border px-4 py-2 text-sm font-semibold"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>
