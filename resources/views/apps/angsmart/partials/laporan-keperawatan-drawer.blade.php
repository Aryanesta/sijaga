<template x-teleport="body">
    <div
        x-show="drawerOpen"
        x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-label="Tambah laporan keperawatan"
    >
        <button
            type="button"
            class="absolute inset-0 bg-black/40"
            @click="closeDrawer()"
            aria-label="Tutup"
        ></button>

        <div
            class="relative flex max-h-[min(90vh,40rem)] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-rs-border bg-rs-surface shadow-xl"
            @click.stop
        >
            <div class="flex items-center justify-between border-b border-rs-border px-5 py-4 shrink-0">
                <h2 class="text-lg font-bold text-rs-text-primary">Tambah laporan keperawatan</h2>
                <button
                    type="button"
                    class="rounded-lg p-2 text-rs-text-secondary hover:bg-rs-background"
                    @click="closeDrawer()"
                    aria-label="Tutup"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form
                method="POST"
                action="{{ route('apps.angsmart.handover.store') }}"
                class="flex flex-1 flex-col min-h-0"
                @submit.prevent="submitHandover($el)"
            >
                @csrf
                <input type="hidden" name="patient_slug" x-model="selectedSlug" />
                <input type="hidden" name="shift" x-model="shift" />
                <input type="hidden" name="outgoing_nurse" x-model="currentNurse" />
                <input type="hidden" name="incoming_nurse" x-model="incomingNurse" />
                <input type="hidden" name="report_content" x-model="message" />

                <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">
                    <div>
                        <label for="drawer_patient_select" class="block text-sm font-semibold text-rs-text-primary mb-2">Pilih Pasien</label>
                        <select
                            id="drawer_patient_select"
                            x-model="selectedSlug"
                            class="angsmart-filter-input w-full"
                        >
                            @foreach ($patients as $patient)
                                <option value="{{ $patient['slug'] }}">
                                    {{ $patient['name'] }} (No. RM {{ $patient['medical_record'] }}) — Bed {{ $patient['bed'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="drawer_shift" class="block text-sm font-semibold text-rs-text-primary mb-2">Shift</label>
                        <select id="drawer_shift" x-model="shift" class="angsmart-filter-input w-full">
                            <option value="pagi">Pagi</option>
                            <option value="siang">Siang</option>
                            <option value="malam">Malam</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        <div class="flex-1 min-w-0">
                            <label for="drawer_current_nurse" class="block text-sm font-semibold text-rs-text-primary mb-2">Perawat saat ini</label>
                            <input
                                id="drawer_current_nurse"
                                type="text"
                                x-model="currentNurse"
                                class="angsmart-filter-input w-full"
                                autocomplete="off"
                            />
                        </div>
                        <div class="flex shrink-0 items-center justify-center pb-2.5 text-rs-text-secondary" aria-hidden="true">
                            <svg class="h-6 w-6 rotate-90 sm:rotate-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <label for="drawer_incoming_nurse" class="block text-sm font-semibold text-rs-text-primary mb-2">Perawat penerima</label>
                            <select
                                id="drawer_incoming_nurse"
                                x-model="incomingNurse"
                                class="angsmart-filter-input w-full"
                            >
                                <option value="">Pilih perawat penerima</option>
                                <template x-for="name in incomingNurseOptions" :key="name">
                                    <option :value="name" x-text="name"></option>
                                </template>
                            </select>
                            <p
                                x-show="incomingNurseOptions.length === 0"
                                x-cloak
                                class="mt-1.5 text-xs text-rs-text-secondary"
                            >
                                Belum ada perawat terdaftar di sistem.
                            </p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-rs-border/80 bg-white/50 px-4 py-3 text-sm">
                        <template x-if="lastHandoverMessage">
                            <div>
                                <h3 class="font-semibold text-rs-text-primary mb-1">Pesan handover terakhir</h3>
                                <p class="text-xs text-rs-text-secondary mb-2" x-text="lastHandoverMessage.locked_at"></p>
                                <p class="text-rs-text-secondary" x-text="lastHandoverMessage.message"></p>
                            </div>
                        </template>
                        <template x-if="!lastHandoverMessage">
                            <p class="text-rs-text-secondary">Belum ada handover sebelumnya untuk pasien ini.</p>
                        </template>
                    </div>

                    <div>
                        <h3 class="font-semibold text-rs-text-primary mb-2 text-sm">Informasi Pasien</h3>
                        @include('apps.angsmart.partials.handover-patient-info')
                    </div>

                    <div>
                        <h3 class="font-semibold text-rs-text-primary mb-2 text-sm">Rangkuman Asuhan</h3>
                        <ul class="space-y-1.5 text-sm">
                            <template x-for="(line, index) in detail.summary" :key="index">
                                <li class="flex items-start gap-2">
                                    <span class="text-rs-success mt-0.5" aria-hidden="true">✓</span>
                                    <span x-text="line"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div>
                        <label for="drawer_handover_message" class="block text-sm font-semibold mb-2">Pesan handover</label>
                        <textarea
                            id="drawer_handover_message"
                            rows="4"
                            x-model="message"
                            placeholder="Tambahkan catatan untuk shift berikutnya..."
                            class="w-full rounded-xl border-rs-border text-sm"
                        ></textarea>
                    </div>
                </div>

                <div class="shrink-0 flex justify-end gap-3 border-t border-rs-border px-5 py-3">
                    <x-angsmart.button type="button" variant="outline" class="!w-auto shrink-0" @click="closeDrawer()">
                        Batal
                    </x-angsmart.button>
                    <x-angsmart.button type="submit" variant="primary" class="!w-auto shrink-0">
                        Kirim
                    </x-angsmart.button>
                </div>
            </form>
        </div>
    </div>
</template>
