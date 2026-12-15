<aside class="surgicare-sidebar flex w-64 h-[calc(100vh-1rem)] max-h-[calc(100vh-1rem)] flex-col rounded-2xl overflow-hidden">
    <div class="relative z-10 border-b clinical-sidebar-chrome px-3 py-4">
        <a href="{{ route('apps.surgicare.index') }}" class="flex items-center gap-3">
            <span class="clinical-sidebar-icon-tile flex h-10 w-10 shrink-0 items-center justify-center rounded-xl p-1">
                <x-icons.surgicare class="h-8 w-8 shrink-0 text-white" />
            </span>
            <div>
                <p class="clinical-sidebar-chrome-title font-semibold text-lg leading-tight">SURGICARE</p>
                <p class="text-xs font-normal clinical-sidebar-chrome-muted">Edukasi &amp; Persiapan Bedah</p>
            </div>
        </a>
    </div>

    <nav class="relative z-10 flex-1 overflow-y-auto px-2 py-3 space-y-0.5 min-h-0" aria-label="Navigasi Surgicare">
        <x-surgicare.sidebar-nav-item
            :href="route('apps.surgicare.index')"
            :active="request()->routeIs('apps.surgicare.index')"
            label="Beranda"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </x-slot:icon>
        </x-surgicare.sidebar-nav-item>

        <x-surgicare.sidebar-nav-item
            :href="route('apps.surgicare.patients.index')"
            :active="request()->routeIs('apps.surgicare.patients.index')"
            label="Daftar Pasien"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </x-slot:icon>
        </x-surgicare.sidebar-nav-item>

        <x-surgicare.sidebar-nav-item
            :href="route('apps.surgicare.monitoring.index')"
            :active="request()->routeIs('apps.surgicare.monitoring.*')"
            label="Monitoring Edukasi"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </x-slot:icon>
        </x-surgicare.sidebar-nav-item>

        <x-surgicare.sidebar-nav-item
            :href="route('apps.surgicare.guide-content.index')"
            :active="request()->routeIs('apps.surgicare.guide-content.*')"
            label="Kelola Checklist"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </x-slot:icon>
        </x-surgicare.sidebar-nav-item>

        <x-surgicare.sidebar-nav-item
            :href="route('apps.surgicare.guide-quiz.index')"
            :active="request()->routeIs('apps.surgicare.guide-quiz.*')"
            label="Kelola Quiz"
        >
            <x-slot:icon>
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </x-slot:icon>
        </x-surgicare.sidebar-nav-item>
    </nav>

    <div class="relative z-10 shrink-0 border-t clinical-sidebar-chrome">
        <div class="px-3 py-3 text-xs clinical-sidebar-chrome-muted leading-relaxed">
            <p class="font-medium text-white/90">Ruang Angsoka 1</p>
            <p>RSUP Sanglah Denpasar</p>
        </div>

        <div class="px-2 pb-3 space-y-1.5">
            <x-surgicare.sidebar-nav-item
                :href="route('dashboard')"
                :active="false"
                tone="launcher"
                label="Pemilih aplikasi"
            >
                <x-slot:icon>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </x-slot:icon>
            </x-surgicare.sidebar-nav-item>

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
