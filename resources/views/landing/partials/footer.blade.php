<footer class="landing-footer text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 pt-16 pb-12 landing-reveal"
            x-data="landingFooterAccordion()"
            x-init="init()"
        >
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="{{ url('/') }}#hero" class="inline-block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/50 rounded">
                    <span class="text-xl font-black tracking-tight text-white">RS Sehat Sejahtera</span>
                </a>
                <p class="mt-2 text-sm text-white/70 leading-relaxed">
                    Pendamping perawatan Anda dan keluarga.
                </p>

                <ul class="mt-6 space-y-4 text-sm text-white/85">
                    <li class="flex gap-3 items-start">
                        <span class="landing-footer-contact-icon shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/></svg>
                        </span>
                        <span>Jl. Kesehatan No. 1, Jakarta</span>
                    </li>
                    <li class="flex gap-3 items-center">
                        <span class="landing-footer-contact-icon shrink-0" aria-hidden="true">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.56.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.56 1 1 0 01-.24 1.01l-2.2 2.22z"/></svg>
                        </span>
                        <a href="tel:+62215550123" class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/50 rounded">
                            (021) 555-0123
                        </a>
                    </li>
                    <li class="flex gap-3 items-center">
                        <span class="landing-footer-contact-icon shrink-0" aria-hidden="true">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </span>
                        <a href="mailto:info@rssehatsjahtera.id" class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/50 rounded">
                            info@rssehatsjahtera.id
                        </a>
                    </li>
                </ul>

                <a href="tel:+62215550123" class="landing-footer-cta mt-8 inline-flex focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/50">
                    Hubungi kami
                </a>
            </div>

            <div class="landing-footer-nav-col sm:col-span-1">
                <button
                    type="button"
                    class="landing-footer-accordion-trigger lg:hidden"
                    @click="toggle('layanan')"
                    :aria-expanded="isOpen('layanan') ? 'true' : 'false'"
                    aria-controls="footer-nav-layanan"
                >
                    <span class="text-base font-bold">Layanan</span>
                    <svg class="landing-footer-accordion-chevron" :class="{ 'is-open': isOpen('layanan') }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <p class="hidden lg:block text-base font-bold text-white mb-1">Layanan</p>
                <ul id="footer-nav-layanan" class="landing-footer-nav text-sm" x-show="isOpen('layanan')" x-transition.opacity.duration.200ms>
                    <li><a href="#services">Surgicare</a></li>
                    <li><a href="#services">Angsmart</a></li>
                    <li><a href="#services">ANSafe</a></li>
                </ul>
            </div>

            <div class="landing-footer-nav-col sm:col-span-1">
                <button
                    type="button"
                    class="landing-footer-accordion-trigger lg:hidden"
                    @click="toggle('tentang')"
                    :aria-expanded="isOpen('tentang') ? 'true' : 'false'"
                    aria-controls="footer-nav-tentang"
                >
                    <span class="text-base font-bold">Tentang</span>
                    <svg class="landing-footer-accordion-chevron" :class="{ 'is-open': isOpen('tentang') }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <p class="hidden lg:block text-base font-bold text-white mb-1">Tentang</p>
                <ul id="footer-nav-tentang" class="landing-footer-nav text-sm" x-show="isOpen('tentang')" x-transition.opacity.duration.200ms>
                    <li><a href="#about">Perjalanan layanan</a></li>
                    <li><a href="#patient-care">Galeri</a></li>
                </ul>
            </div>

            <div class="landing-footer-nav-col sm:col-span-1">
                <button
                    type="button"
                    class="landing-footer-accordion-trigger lg:hidden"
                    @click="toggle('pasien')"
                    :aria-expanded="isOpen('pasien') ? 'true' : 'false'"
                    aria-controls="footer-nav-pasien"
                >
                    <span class="text-base font-bold">Untuk pasien</span>
                    <svg class="landing-footer-accordion-chevron" :class="{ 'is-open': isOpen('pasien') }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <p class="hidden lg:block text-base font-bold text-white mb-1">Untuk pasien</p>
                <ul id="footer-nav-pasien" class="landing-footer-nav text-sm" x-show="isOpen('pasien')" x-transition.opacity.duration.200ms>
                    <li><a href="{{ route('login') }}">Masuk ke Aplikasi</a></li>
                    <li>
                        <a href="tel:+62215550123">Kontak</a>
                    </li>
                </ul>
            </div>

            <div class="landing-footer-nav-col sm:col-span-1">
                <button
                    type="button"
                    class="landing-footer-accordion-trigger lg:hidden"
                    @click="toggle('kebijakan')"
                    :aria-expanded="isOpen('kebijakan') ? 'true' : 'false'"
                    aria-controls="footer-nav-kebijakan"
                >
                    <span class="text-base font-bold">Kebijakan</span>
                    <svg class="landing-footer-accordion-chevron" :class="{ 'is-open': isOpen('kebijakan') }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <p class="hidden lg:block text-base font-bold text-white mb-1">Kebijakan</p>
                <ul id="footer-nav-kebijakan" class="landing-footer-nav text-sm" x-show="isOpen('kebijakan')" x-transition.opacity.duration.200ms>
                    <li><a href="#">Privasi</a></li>
                    <li><a href="#">Syarat &amp; ketentuan</a></li>
                </ul>
            </div>
        </div>

        <div class="landing-footer-social pb-8 landing-reveal">
            <a href="#" class="landing-footer-social-link" aria-label="Facebook">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="#" class="landing-footer-social-link" aria-label="Instagram">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
            </a>
            <a href="#" class="landing-footer-social-link" aria-label="YouTube">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
            <a href="#" class="landing-footer-social-link" aria-label="LinkedIn">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 114.126 0 2.063 2.063 0 01-2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
            <a href="#" class="landing-footer-social-link" aria-label="X">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
        </div>

        <p class="pb-10 text-center text-xs sm:text-sm text-white/60 landing-reveal">
            &copy; {{ date('Y') }} RS Sehat Sejahtera. Hak Cipta Dilindungi Undang-Undang.
        </p>
    </div>
</footer>
