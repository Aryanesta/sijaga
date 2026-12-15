<aside class="angsmart-sidebar flex w-64 h-[calc(100vh-1rem)] max-h-[calc(100vh-1rem)] flex-col rounded-2xl overflow-hidden">
    <div class="relative z-10 border-b clinical-sidebar-chrome px-3 py-4">
        <a href="{{ route('apps.angsmart.index') }}" class="flex items-center gap-3">
            <span class="clinical-sidebar-icon-tile flex h-10 w-10 shrink-0 items-center justify-center rounded-xl p-1">
                <x-icons.angsmart class="h-8 w-8 shrink-0 text-white" />
            </span>
            <div>
                <p class="clinical-sidebar-chrome-title font-semibold text-lg leading-tight">ANGSMART</p>
                <p class="text-xs font-normal clinical-sidebar-chrome-muted">Asuhan &amp; Handover Keperawatan</p>
            </div>
        </a>
    </div>

    <nav class="relative z-10 flex-1 overflow-y-auto px-2 py-3 space-y-0.5" aria-label="Navigasi Angsmart">
        <x-angsmart.sidebar-nav-item
            :href="route('apps.angsmart.index')"
            :active="request()->routeIs('apps.angsmart.index')"
            label="Dashboard"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </x-slot:icon>
        </x-angsmart.sidebar-nav-item>

        <x-angsmart.sidebar-nav-item
            :href="route('apps.angsmart.patients.index')"
            :active="request()->routeIs('apps.angsmart.patients.index')"
            label="Daftar Pasien"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </x-slot:icon>
        </x-angsmart.sidebar-nav-item>

        <x-angsmart.sidebar-nav-item
            :href="route('apps.angsmart.nursing-care.index')"
            :active="request()->routeIs('apps.angsmart.nursing-care.*', 'apps.angsmart.patients.nursing-care')"
            label="Asuhan Keperawatan"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </x-slot:icon>
        </x-angsmart.sidebar-nav-item>

        <x-angsmart.sidebar-nav-item
            :href="route('apps.angsmart.handover.index')"
            :active="request()->routeIs('apps.angsmart.handover.*')"
            label="Laporan Keperawatan"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </x-slot:icon>
        </x-angsmart.sidebar-nav-item>

    </nav>

    <div class="relative z-10 shrink-0 border-t clinical-sidebar-chrome">
        <div class="px-3 py-3 text-xs clinical-sidebar-chrome-muted leading-relaxed">
            <p class="font-medium text-white/90">Ruang Angsoka 1</p>
            <p>RSUP Sanglah Denpasar</p>
        </div>

        <div class="px-2 pb-3 space-y-1.5">
            <x-angsmart.sidebar-nav-item
                :href="route('dashboard')"
                :active="false"
                tone="launcher"
                label="Pemilih aplikasi"
            >
                <x-slot:icon>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </x-slot:icon>
            </x-angsmart.sidebar-nav-item>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="clinical-sidebar-logout flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200"
                >
                    <svg class="h-7 w-7 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>
