<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <x-favicon />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body @class([
        'font-sans antialiased text-rs-text-primary',
    ])>
        @if ($portal)
            <div class="portal-shell flex h-dvh min-h-0 w-full flex-col overflow-hidden">
                <div class="portal-bg" aria-hidden="true"></div>
                <div class="portal-dot-grid" aria-hidden="true"></div>
                <x-portal-background-decor />

                <div
                    class="relative z-10 flex h-full min-h-0 w-full flex-col"
                    x-data="portalShell()"
                    x-init="init()"
                >
                    <header class="grid grid-cols-[2.5rem_1fr_2.5rem] sm:grid-cols-[3rem_1fr_3rem] items-center px-4 sm:px-8 pt-6 sm:pt-8 pb-2">
                        <div aria-hidden="true"></div>
                        <div aria-hidden="true"></div>
                        <div class="flex justify-end">
                            <button
                                type="button"
                                class="lg:hidden flex h-9 w-9 items-center justify-center rounded-md border border-landing-highlight/30 bg-landing-highlight text-sm font-bold text-white shadow-sm transition hover:bg-landing-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-landing-highlight/40 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-100"
                                @click="openProfileDrawer()"
                                aria-label="Buka profil"
                            >
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </button>
                        </div>
                    </header>

                    <main class="portal-launcher-main flex min-h-0 flex-1 flex-col overflow-x-hidden overflow-y-auto px-4 sm:px-8 lg:px-10 pb-8 sm:pb-10 pt-4">
                        <div class="mx-auto flex w-full max-w-[1400px] flex-col">
                            {{ $slot }}
                        </div>
                    </main>

                    <template x-teleport="body">
                        <div
                            x-show="profileDrawerOpen"
                            x-cloak
                            class="fixed inset-0 z-[100] lg:hidden"
                            role="dialog"
                            aria-modal="true"
                            aria-label="Profil pengguna"
                        >
                            <button
                                type="button"
                                class="absolute inset-0 bg-black/40"
                                x-show="profileDrawerOpen"
                                x-transition:enter="ease-out duration-200"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="ease-in duration-200"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                @click="closeProfileDrawer()"
                                aria-label="Tutup"
                            ></button>

                            <div
                                class="absolute inset-y-0 right-0 flex w-full max-w-sm sm:max-w-md flex-col bg-white shadow-xl border-l border-slate-200"
                                x-show="profileDrawerOpen"
                                x-transition:enter="ease-out duration-200"
                                x-transition:enter-start="translate-x-full"
                                x-transition:enter-end="translate-x-0"
                                x-transition:leave="ease-in duration-200"
                                x-transition:leave-start="translate-x-0"
                                x-transition:leave-end="translate-x-full"
                            >
                                <div class="flex shrink-0 items-center justify-between border-b border-slate-200 px-4 py-3">
                                    <h2 class="text-lg font-semibold text-slate-900">Profil</h2>
                                    <button
                                        type="button"
                                        class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary/30"
                                        @click="closeProfileDrawer()"
                                        aria-label="Tutup panel profil"
                                    >
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex-1 overflow-y-auto p-4 sm:p-5">
                                    <x-portal-profile-panel embedded />
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        @else
            <div class="min-h-screen bg-white flex flex-col">
                <header class="flex items-center justify-end px-4 sm:px-8 py-3">
                    <div class="flex items-center gap-2 sm:gap-4">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="flex items-center gap-2 rounded-lg px-2 py-1.5 hover:bg-white/60 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary/40">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-rs-primary text-sm font-bold text-white shadow-sm">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span class="hidden sm:block text-left">
                                        <span class="block text-sm font-semibold text-rs-text-primary leading-tight">{{ Auth::user()->name }}</span>
                                        <span class="block text-xs text-rs-text-secondary">
                                            {{ Auth::user()->role instanceof \App\Enums\UserRole ? Auth::user()->role->label() : ucfirst((string) Auth::user()->role) }}
                                        </span>
                                    </span>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <main class="flex-1 flex flex-col items-stretch px-4 sm:px-8 lg:px-12 pt-8 sm:pt-12 pb-16">
                    <div class="max-w-6xl mx-auto w-full">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        @endif
    </body>
</html>
