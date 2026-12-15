<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ANSafe — {{ config('app.name') }}</title>

        <x-favicon />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="ansafe-theme font-ansafe antialiased ansafe-patient-canvas relative overflow-x-hidden"
        x-data="{
            headerScrolled: false,
            updateHeaderScrolled() {
                this.headerScrolled = window.scrollY > 12;
            },
        }"
        x-init="updateHeaderScrolled()"
        @scroll.window="updateHeaderScrolled()"
    >
        <x-clinical-patient-portal-ambient variant="ansafe" />

        <div class="relative z-10 min-h-screen flex flex-col">
            <header class="ansafe-patient-header">
                <div class="mx-auto max-w-7xl">
                    <div
                        class="ansafe-patient-header-card"
                        :class="headerScrolled ? 'ansafe-patient-header-card--scrolled' : ''"
                    >
                        <div class="flex items-center justify-between gap-4">
                            <a
                                href="{{ route('apps.ansafe.patient.index') }}"
                                class="flex min-w-0 items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40"
                            >
                                <x-icons.ansafe class="h-10 w-10 shrink-0 text-white sm:h-11 sm:w-11" />
                                <div class="min-w-0">
                                    <p class="ansafe-patient-header-tagline text-xs font-medium uppercase tracking-wide">Video keselamatan risiko jatuh</p>
                                    <p class="text-lg ansafe-patient-header-brand sm:text-xl">ANSafe</p>
                                </div>
                            </a>

                            <div class="flex shrink-0 items-center gap-3">
                                <x-ansafe.patient.app-launcher-link />
                                <x-clinical.user-profile-menu
                                    avatar-class="bg-white text-ansafe-brand-dark"
                                    profile-name-class="ansafe-patient-header-profile-name"
                                    profile-role-class="ansafe-patient-header-profile-role"
                                    :show-logout="true"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 pt-4 pb-6 sm:px-6 sm:pt-6 lg:px-8 lg:pt-8 lg:pb-8">
                <div class="mx-auto max-w-7xl">
                    @if (session('status'))
                        <script type="application/json" id="ansafe-patient-session-flash">@json(session('status'))</script>
                    @endif

                    @if ($errors->any())
                        <script type="application/json" id="ansafe-patient-validation-flash">@json($errors->all())</script>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
