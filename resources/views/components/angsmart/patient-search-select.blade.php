@props([
    'patients',
    'selectedSlug' => null,
])

<div
    x-data="angsmartPatientSearchSelect(@js($patients), @js($selectedSlug))"
    @click.outside="open = false"
    :class="open ? 'z-50' : 'z-30'"
    class="relative mb-6 animate-element animate-delay-100"
>
    <label for="angsmart_nursing_patient_search" class="block text-sm font-semibold text-rs-text-primary mb-2">
        Pilih pasien
    </label>
    <div class="relative max-w-xl w-full">
        <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 z-10 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
        <input
            id="angsmart_nursing_patient_search"
            type="text"
            inputmode="search"
            x-model="query"
            @focus="onFocus()"
            @input="onInput()"
            placeholder="Cari nama pasien..."
            class="angsmart-filter-input w-full py-2.5 pl-10 pr-10"
            autocomplete="off"
            role="combobox"
            :aria-expanded="open"
            aria-controls="angsmart_nursing_patient_search_list"
            aria-autocomplete="list"
        />
        <button
            type="button"
            x-show="selectedSlug || query.trim() !== ''"
            x-cloak
            @click="clear()"
            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-rs-text-secondary hover:bg-white/60 hover:text-rs-text-primary transition-colors"
            aria-label="Hapus pilihan pasien"
        >
            <span class="text-lg leading-none" aria-hidden="true">&times;</span>
        </button>

        <ul
            id="angsmart_nursing_patient_search_list"
            x-show="open && filteredPatients().length > 0"
            x-cloak
            class="absolute z-[60] mt-1 max-h-60 w-full overflow-y-auto rounded-xl border border-rs-border bg-white shadow-lg"
            role="listbox"
        >
            <template x-for="patient in filteredPatients()" :key="patient.slug">
                <li role="option">
                    <button
                        type="button"
                        class="w-full px-4 py-2.5 text-left text-sm text-rs-text-primary hover:bg-angsmart-brand-light/30 transition-colors"
                        @click="select(patient)"
                        x-text="labelFor(patient)"
                    ></button>
                </li>
            </template>
        </ul>

        <p
            x-show="open && query.trim() !== '' && filteredPatients().length === 0"
            x-cloak
            class="absolute z-[60] mt-1 w-full rounded-xl border border-rs-border bg-white px-4 py-3 text-sm text-rs-text-secondary shadow-lg"
        >
            Tidak ada pasien ditemukan.
        </p>
    </div>
</div>
