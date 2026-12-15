<div class="flex flex-col gap-3 lg:flex-row lg:items-center">
    <label class="flex-1 relative">
        <span class="sr-only">Cari pasien</span>
        <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
        <input
            type="text"
            inputmode="search"
            x-model="search"
            placeholder="Cari nama pasien / No. RM / kamar / diagnosa..."
            class="surgicare-filter-input w-full pl-10 pr-4 py-2.5"
        />
    </label>

    <select x-model="phase" class="surgicare-filter-input py-2.5 min-w-[10rem]" aria-label="Status Perawatan">
        @foreach ($phaseOptions as $option)
            <option value="{{ $option }}">{{ $option }}</option>
        @endforeach
    </select>
</div>
