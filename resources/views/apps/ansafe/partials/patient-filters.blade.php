<div class="flex flex-col gap-3 lg:flex-row lg:items-center">
    <label class="flex-1 relative">
        <span class="sr-only">Cari pasien</span>
        <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
        <input
            type="search"
            x-model="search"
            placeholder="Cari nama pasien / No. RM / Bed / Diagnosis..."
            class="ansafe-filter-input w-full pl-10 pr-4 py-2.5"
        />
    </label>

    <select x-model="room" class="ansafe-filter-input py-2.5">
        @foreach ($roomOptions as $option)
            <option value="{{ $option }}">{{ $option }}</option>
        @endforeach
    </select>

    <button
        type="button"
        @click="resetFilters()"
        class="ansafe-btn-primary rounded-xl px-4 py-2.5 text-sm font-semibold whitespace-nowrap"
    >
        Reset
    </button>
</div>
