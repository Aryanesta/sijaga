<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $module === 'nurses' ? 'Data Perawat' : 'Data Pasien' }} — {{ config('app.name') }}</title>

        <x-favicon />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        @class([
            'mdp-admin font-mdp antialiased text-rs-text-primary min-h-screen',
            'mdp-nurse-admin bg-nurse-canvas' => $module === 'nurses',
            'bg-mdp-canvas' => $module !== 'nurses',
        ])
        x-data="{
            sidebarOpen: false,
            headerScrolled: false,
            updateHeaderScrolled() {
                this.headerScrolled = window.scrollY > 12;
            },
        }"
        x-init="updateHeaderScrolled()"
        @scroll.window="updateHeaderScrolled()"
    >
        <div class="min-h-screen">
            <div
                class="fixed inset-0 z-40 bg-black/40 lg:hidden"
                x-show="sidebarOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="sidebarOpen = false"
                x-cloak
            ></div>

            <div
                class="fixed inset-y-0 left-0 z-50 w-[calc(16rem+1rem)] max-w-[90vw] p-2 transform transition-transform duration-300 ease-out lg:translate-x-0"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            >
                @if ($module === 'nurses')
                    <x-mdp.nurse-sidebar />
                @else
                    <x-mdp.sidebar />
                @endif
            </div>

            <div class="relative flex flex-col min-w-0 min-h-screen lg:pl-[calc(16rem+1rem)]">
                <x-clinical.staff-portal-ambient :variant="$module === 'nurses' ? 'nurse' : 'mdp'" />
                <div class="relative z-10 flex flex-1 flex-col min-h-screen animate-page-enter">
                    <header class="sticky top-0 z-30 px-4 sm:px-6 md:px-8 pt-3 md:pt-4 animate-element">
                        <div
                            class="clinical-admin-chrome rounded-xl border shadow-sm px-4 py-3 md:px-5 md:py-3.5 transition-shadow duration-200 ease-out"
                            :class="headerScrolled ? 'shadow-md' : ''"
                        >
                            <div class="flex flex-row items-center justify-between gap-3 min-w-0">
                                <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                                    <button
                                        type="button"
                                        class="clinical-chrome-menu-btn lg:hidden shrink-0 rounded-lg p-2 transition-colors duration-200"
                                        @click="sidebarOpen = true"
                                        aria-label="Buka menu"
                                    >
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                        </svg>
                                    </button>
                                    @if ($pageTitle)
                                        <h1 class="flex items-center gap-2 min-w-0 text-base font-bold text-white lg:hidden">
                                            @if ($module === 'nurses')
                                                <x-clinical.mobile-module-logo label="Data Perawat">
                                                    <x-icons.nurses class="h-7 w-7 text-white" />
                                                </x-clinical.mobile-module-logo>
                                            @else
                                                <x-clinical.mobile-module-logo label="Data Pasien">
                                                    <x-icons.patients class="h-7 w-7 text-white" />
                                                </x-clinical.mobile-module-logo>
                                            @endif
                                            <span class="text-white/50 font-normal shrink-0" aria-hidden="true">|</span>
                                            <span class="truncate">{{ $pageTitle }}</span>
                                        </h1>
                                        <h1 class="hidden lg:block text-xl md:text-2xl font-bold tracking-tight text-white truncate min-w-0">
                                            {{ $pageTitle }}
                                        </h1>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                                    <x-mdp.live-datetime class="hidden md:flex max-w-md shrink min-w-0" compact chrome />
                                    <x-clinical.user-profile-menu
                                        :avatar-class="$module === 'nurses' ? 'bg-white text-nurse-brand-dark' : 'bg-white text-mdp-brand-dark'"
                                        profile-name-class="text-white"
                                        profile-role-class="text-white/75"
                                        chrome-trigger
                                    />
                                </div>
                            </div>
                        </div>
                    </header>

                    <main class="relative flex-1 flex flex-col min-h-0 px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6 lg:pt-8 pb-4 sm:pb-6 lg:pb-8 overflow-x-auto animate-element animate-delay-100">
                        <div class="relative z-10 flex min-h-0 flex-1 flex-col">
                            {{ $slot }}
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
