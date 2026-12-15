<x-mdp-layout pageTitle="Daftar Perawat" module="nurses">
    <div
        x-data="integrationNurseCrud(@js($nurses), @js($api))"
        x-init="init()"
        class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] gap-4 animate-element animate-delay-100"
    >
        @include('integration.nurses.partials.nurse-form-modal')

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between shrink-0">
            <label class="relative flex-1 min-w-0 w-full sm:max-w-md" for="nurse-search">
                <span class="sr-only">Cari perawat</span>
                <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
                <input id="nurse-search" type="search" x-model="search" @input="page = 1" placeholder="Cari nama, username, NIP, unit..." class="mdp-filter-input w-full rounded-xl py-2.5 pl-10 pr-4 text-sm focus:border-nurse-brand focus:ring-nurse-brand" />
            </label>
            <button type="button" @click="openCreateForm()" class="mdp-btn-primary inline-flex shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-semibold"><span aria-hidden="true">+</span> Tambah perawat</button>
        </div>

        <p x-show="loading" x-cloak class="text-sm text-rs-text-secondary" aria-live="polite">Memuat data perawat…</p>

        <div class="flex flex-1 flex-col min-h-0 gap-3">
            @include('integration.nurses.partials.nurse-table')
        </div>

        @include('integration.partials.password-credential-modal')
    </div>
</x-mdp-layout>
