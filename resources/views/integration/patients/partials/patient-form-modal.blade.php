<template x-teleport="body">
<div
    x-show="formOpen"
    x-cloak
    @keydown.escape.window="formOpen && closeForm()"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    :aria-labelledby="formMode === 'create' ? 'patient-form-title-create' : 'patient-form-title-edit'"
>
    <div class="absolute inset-0 bg-black/40" @click="closeForm()"></div>

    <x-mdp.modal-panel>
        <h2
            id="patient-form-title-create"
            x-show="formMode === 'create'"
            class="text-lg font-bold text-slate-900 mb-4"
        >
            Tambah pasien baru
        </h2>
        <h2
            id="patient-form-title-edit"
            x-show="formMode === 'edit'"
            x-cloak
            class="text-lg font-bold text-slate-900 mb-4"
        >
            Ubah data pasien
        </h2>

        <form class="space-y-4" @submit.prevent="submitForm()">
            <div>
                <label for="patient_name" class="block text-sm font-medium text-rs-text-primary mb-1">Nama Pasien</label>
                <input
                    id="patient_name"
                    type="text"
                    x-model="form.name"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.name" x-text="formErrors.name" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>
            <div>
                <label for="patient_medical_record" class="block text-sm font-medium text-rs-text-primary mb-1">No. RM</label>
                <input
                    id="patient_medical_record"
                    type="text"
                    x-model="form.medical_record"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.medical_record" x-text="formErrors.medical_record" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>
            <div>
                <label for="patient_room_bed" class="block text-sm font-medium text-rs-text-primary mb-1">Kamar / Bed</label>
                <input
                    id="patient_room_bed"
                    type="text"
                    x-model="form.room_bed"
                    placeholder="Contoh: Angsoka 1 / 102"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.room_bed" x-text="formErrors.room_bed" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>
            <div>
                <label for="patient_diagnosis" class="block text-sm font-medium text-rs-text-primary mb-1">Diagnosa</label>
                <input
                    id="patient_diagnosis"
                    type="text"
                    x-model="form.diagnosis"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.diagnosis" x-text="formErrors.diagnosis" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>
            <div>
                <label for="patient_procedure" class="block text-sm font-medium text-rs-text-primary mb-1">Jenis Tindakan</label>
                <input
                    id="patient_procedure"
                    type="text"
                    x-model="form.procedure"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                />
                <p x-show="formErrors.procedure" x-text="formErrors.procedure" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>
            <div>
                <span id="patient_date_of_birth_label" class="block text-sm font-medium text-rs-text-primary mb-1">Tanggal Lahir</span>
                <div
                    class="grid grid-cols-3 gap-2"
                    role="group"
                    aria-labelledby="patient_date_of_birth_label"
                >
                    <div class="min-w-0">
                        <label for="patient_dob_day" class="sr-only">Hari</label>
                        <select
                            id="patient_dob_day"
                            x-model="dobDay"
                            @change="onDobPartChange()"
                            class="mdp-filter-input w-full py-2.5 text-sm"
                        >
                            <option value="">Hari</option>
                            <template x-for="day in dobDayOptions()" :key="day">
                                <option :value="day" x-text="day"></option>
                            </template>
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="patient_dob_month" class="sr-only">Bulan</label>
                        <select
                            id="patient_dob_month"
                            x-model="dobMonth"
                            @change="onDobPartChange()"
                            class="mdp-filter-input w-full py-2.5 text-sm"
                        >
                            <option value="">Bulan</option>
                            <template x-for="month in dobMonthOptions" :key="month.value">
                                <option :value="month.value" x-text="month.label"></option>
                            </template>
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="patient_dob_year" class="sr-only">Tahun</label>
                        <select
                            id="patient_dob_year"
                            x-model="dobYear"
                            @change="onDobPartChange()"
                            class="mdp-filter-input w-full py-2.5 text-sm"
                        >
                            <option value="">Tahun</option>
                            <template x-for="year in dobYearOptions()" :key="year">
                                <option :value="year" x-text="year"></option>
                            </template>
                        </select>
                    </div>
                </div>
                <p x-show="formErrors.date_of_birth" x-text="formErrors.date_of_birth" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>
            <div>
                <label for="patient_gender" class="block text-sm font-medium text-rs-text-primary mb-1">Gender</label>
                <select
                    id="patient_gender"
                    x-model="form.gender"
                    class="mdp-filter-input w-full py-2.5 text-sm"
                >
                    <template x-for="option in genderOptions" :key="option.value">
                        <option :value="option.value" x-text="option.label"></option>
                    </template>
                </select>
                <p x-show="formErrors.gender" x-text="formErrors.gender" class="mt-1 text-xs text-rs-emergency-dark"></p>
            </div>

            <p class="text-xs text-rs-text-secondary">
                Status pasien diubah melalui aksi <span class="font-semibold">Pulangkan</span>, bukan dari formulir ini.
            </p>

            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    @click="closeForm()"
                    class="mdp-btn-outline rounded-xl px-4 py-2.5 text-sm font-semibold"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="mdp-btn-primary rounded-xl px-4 py-2.5 text-sm font-semibold"
                >
                    Simpan
                </button>
            </div>
        </form>
    </x-mdp.modal-panel>
</div>
</template>
