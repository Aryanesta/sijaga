<header class="fixed top-3 sm:top-4 inset-x-0 z-50 px-3 sm:px-4 lg:px-6 transition-all duration-300">
    <div
        class="max-w-7xl mx-auto rounded-2xl border shadow-md transition-all duration-300"
        :class="overHero ? 'bg-white/80 backdrop-blur-md border-landing-highlight/15' : 'bg-white/90 backdrop-blur-md border-landing-brand/15'"
    >
        <div class="flex items-center justify-between gap-4 py-3 sm:py-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}#hero" class="min-w-0 shrink-0 group">
                <span class="block text-base sm:text-lg font-black tracking-tight leading-tight text-black">
                    System Healthcare
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-black/80">
                <a href="#hero" class="hover:text-black transition-colors">Beranda</a>
                <a href="#services" class="hover:text-black transition-colors">Layanan</a>
                <a href="#about" class="hover:text-black transition-colors">Perjalanan</a>
                <a href="#patient-care" class="hover:text-black transition-colors">Perawatan</a>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="landing-glossy-cta-hero px-4 py-2 text-xs sm:text-sm sm:px-5 sm:py-2.5"
                    >
                        <span class="hidden sm:inline">Buka Dashboard</span>
                        <span class="sm:hidden">Dashboard</span>
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="landing-glossy-cta-hero px-4 py-2 text-xs sm:text-sm sm:px-5 sm:py-2.5"
                    >
                        <span class="hidden sm:inline">Masuk Sistem</span>
                        <span class="sm:hidden">Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
