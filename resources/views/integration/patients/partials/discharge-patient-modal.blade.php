<template x-teleport="body">
<div
    x-show="dischargeOpen"
    x-cloak
    @keydown.escape.window="dischargeOpen && closeDischargeConfirm()"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="discharge-patient-title"
>
    <div class="absolute inset-0 bg-black/40" @click="closeDischargeConfirm()"></div>

    <x-mdp.modal-panel max-width="max-w-md">
        <h2 id="discharge-patient-title" class="text-lg font-bold text-slate-900 mb-2">Pulangkan pasien?</h2>
        <p class="mdp-modal-lead mb-3">
            Pasien
            <span class="font-semibold text-rs-text-primary" x-text="patientToDischarge?.name"></span>
            (No. RM
            <span class="font-semibold" x-text="patientToDischarge?.medical_record"></span>)
            akan dipindahkan ke <span class="font-semibold">Riwayat rawat</span>. Data keperawatan episode ini tetap tersimpan
            dan tidak dihapus.
        </p>
        <div class="mdp-modal-callout mb-6">
            Pasien tidak akan muncul lagi di daftar aktif modul Surgicare, Angsmart, dan ANSafe hingga dilakukan rawat ulang.
        </div>

        <div class="flex justify-end gap-2">
            <button
                type="button"
                @click="closeDischargeConfirm()"
                class="mdp-btn-outline rounded-xl px-4 py-2.5 text-sm font-semibold"
            >
                Batal
            </button>
            <button
                type="button"
                @click="confirmDischarge()"
                class="mdp-btn-primary rounded-xl px-4 py-2.5 text-sm font-semibold"
            >
                Ya, pulangkan
            </button>
        </div>
    </x-mdp.modal-panel>
</div>
</template>
