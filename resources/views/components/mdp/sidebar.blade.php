<aside class="mdp-sidebar flex w-64 h-[calc(100vh-1rem)] max-h-[calc(100vh-1rem)] flex-col rounded-2xl overflow-hidden">
    <div class="relative z-10 border-b clinical-sidebar-chrome px-3 py-4">
        <a href="{{ route('integration.patients.index') }}" class="flex items-center gap-3">
            <span class="clinical-sidebar-icon-tile flex h-10 w-10 shrink-0 items-center justify-center rounded-xl">
                <x-icons.patients class="h-7 w-7 text-white" />
            </span>
            <div>
                <p class="clinical-sidebar-chrome-title font-semibold text-lg leading-tight">Data Pasien</p>
                <p class="text-xs font-normal clinical-sidebar-chrome-muted">Manajemen Master</p>
            </div>
        </a>
    </div>

    <nav class="relative z-10 flex-1 overflow-y-auto px-2 py-3 space-y-0.5" aria-label="Navigasi Data Pasien">
        <x-mdp.sidebar-nav-item
            :href="route('integration.patients.index')"
            :active="request()->routeIs('integration.patients.index')"
            label="Daftar Pasien Aktif"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </x-slot:icon>
        </x-mdp.sidebar-nav-item>

        <x-mdp.sidebar-nav-item
            :href="route('integration.patients.history.index')"
            :active="request()->routeIs('integration.patients.history.index')"
            label="Riwayat Rawat"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </x-slot:icon>
        </x-mdp.sidebar-nav-item>

        <x-mdp.sidebar-nav-item
            :href="route('integration.patients.password-attention.index')"
            :active="request()->routeIs('integration.patients.password-attention.*')"
            label="Tindakan kata sandi"
            :badge="$passwordAttentionCount ?? 0"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </x-slot:icon>
        </x-mdp.sidebar-nav-item>
    </nav>

    <div class="relative z-10 shrink-0 border-t clinical-sidebar-chrome">
        <div class="px-3 py-3 text-xs clinical-sidebar-chrome-muted leading-relaxed">
            <p class="font-medium text-white/90">Master Data</p>
            <p>RSUP Sanglah Denpasar</p>
        </div>

        <div class="px-2 pb-3 space-y-1.5">
            <x-mdp.sidebar-nav-item
                :href="route('dashboard')"
                :active="false"
                tone="launcher"
                label="Pemilih aplikasi"
            >
                <x-slot:icon>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </x-slot:icon>
            </x-mdp.sidebar-nav-item>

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
