<template x-teleport="body">
<div
    x-show="formOpen"
    x-cloak
    @keydown.escape.window="formOpen && closeForm()"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    :aria-labelledby="formMode === 'create' ? 'nurse-form-title-create' : 'nurse-form-title-edit'"
>
    <div class="absolute inset-0 bg-black/40" @click="closeForm()"></div>

    <x-mdp.modal-panel>
        <h2
            id="nurse-form-title-create"
            x-show="formMode === 'create'"
            class="text-lg font-bold text-slate-900 mb-4"
        >
            Tambah perawat
        </h2>
        <h2
            id="nurse-form-title-edit"
            x-show="formMode === 'edit'"
            x-cloak
            class="text-lg font-bold text-slate-900 mb-4"
        >
            Ubah data perawat
        </h2>

        <form class="space-y-4" @submit.prevent="submitForm()">
            <div>
                <label for="nurse_name" class="block text-sm font-medium text-rs-text-primary mb-1">Nama Lengkap</label>
                <input
                    id="nurse_name"
                    type="text"
                    x-model="form.name"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.name" x-text="formErrors.name" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>

            <div x-show="formMode === 'create'">
                <label for="nurse_username" class="block text-sm font-medium text-rs-text-primary mb-1">Username (ID login)</label>
                <input
                    id="nurse_username"
                    type="text"
                    x-model="form.username"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                    autocomplete="off"
                />
                <p class="mt-1 text-xs text-rs-text-secondary">Password awal: <span class="font-semibold">password</span></p>
                <p x-show="formErrors.username" x-text="formErrors.username" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>

            <div x-show="formMode === 'edit'" x-cloak>
                <p class="text-sm font-medium text-rs-text-primary mb-1">Username (ID login)</p>
                <p class="mdp-filter-input w-full py-2.5 text-sm bg-slate-50 text-rs-text-secondary" x-text="form.username"></p>
            </div>

            <div>
                <label for="nurse_license" class="block text-sm font-medium text-rs-text-primary mb-1">NIP / ID Pegawai</label>
                <input
                    id="nurse_license"
                    type="text"
                    x-model="form.license_number"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.license_number" x-text="formErrors.license_number" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>

            <div>
                <label for="nurse_work_unit" class="block text-sm font-medium text-rs-text-primary mb-1">Jabatan / Ruangan</label>
                <input
                    id="nurse_work_unit"
                    type="text"
                    x-model="form.work_unit"
                    placeholder="Contoh: Ruang Angsoka"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.work_unit" x-text="formErrors.work_unit" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
                <button type="button" @click="closeForm()" class="mdp-btn-secondary rounded-xl px-4 py-2.5 text-sm font-semibold">Batal</button>
                <button type="submit" class="mdp-btn-primary rounded-xl px-4 py-2.5 text-sm font-semibold">Simpan</button>
            </div>
        </form>
    </x-mdp.modal-panel>
</div>
</template>
