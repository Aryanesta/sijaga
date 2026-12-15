<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>
            Surgicare
            @if (filled($pageTitle ?? null))
                — {{ $pageTitle }}
            @endif
            — {{ config('app.name') }}
        </title>

        <x-favicon />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="font-surgicare antialiased surgicare-patient-canvas relative overflow-x-hidden"
        x-data="{
            headerScrolled: false,
            updateHeaderScrolled() {
                this.headerScrolled = window.scrollY > 12;
            },
        }"
        x-init="updateHeaderScrolled()"
        @scroll.window="updateHeaderScrolled()"
    >
        <x-clinical-patient-portal-ambient variant="surgicare" />

        @php
            $userRole = auth()->user()?->role;
            $isPortalPatient = $userRole instanceof \App\Enums\UserRole
                && $userRole === \App\Enums\UserRole::Patient;
        @endphp

        <div class="relative z-10 min-h-screen flex flex-col">
            <header class="surgicare-patient-header">
                <div class="mx-auto max-w-7xl">
                    <div
                        class="surgicare-patient-header-card"
                        :class="headerScrolled ? 'surgicare-patient-header-card--scrolled' : ''"
                    >
                        <div class="flex items-center justify-between gap-4">
                        <a
                            href="{{ route('apps.surgicare.patient.index') }}"
                            class="flex min-w-0 items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40"
                        >
                            <x-icons.surgicare class="h-10 w-10 shrink-0 text-white sm:h-11 sm:w-11" />
                            <div class="min-w-0">
                                <p class="surgicare-patient-header-tagline text-xs font-medium uppercase tracking-wide">Edukasi pasien bedah</p>
                                <p class="text-lg font-bold surgicare-patient-header-brand sm:text-xl">Surgicare</p>
                            </div>
                        </a>

                        <div class="flex shrink-0 items-center gap-3">
                            @if (! $isPortalPatient)
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="hidden text-sm font-semibold text-white hover:text-white/90 sm:inline rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40"
                                >
                                    Pemilih aplikasi
                                </a>
                            @endif
                            @if ($isPortalPatient)
                                <x-surgicare.patient.app-launcher-link />
                            @endif
                            <x-clinical.user-profile-menu
                                avatar-class="bg-white text-surgicare-brand-dark"
                                profile-name-class="surgicare-patient-header-profile-name"
                                profile-role-class="surgicare-patient-header-profile-role"
                                :show-logout="true"
                            />
                        </div>
                        </div>
                    </div>
                </div>
            </header>

            @if (session('portal_access_denied'))
                <script type="application/json" id="surgicare-portal-access-denied">@json(session('portal_access_denied'))</script>
            @endif

            <main class="flex-1 px-4 pt-4 pb-6 sm:px-6 sm:pt-6 lg:px-8 lg:pt-8 lg:pb-8">
                <div class="mx-auto max-w-7xl">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
