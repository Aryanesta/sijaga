@props([
    'avatarClass' => 'bg-rs-primary',
    'showLogout' => false,
    'profileNameClass' => 'text-rs-text-primary',
    'profileRoleClass' => 'text-rs-text-secondary',
    'chromeTrigger' => false,
])

@php
    $user = Auth::user();
    $roleLabel = $user->role instanceof \App\Enums\UserRole
        ? $user->role->label()
        : ucfirst((string) $user->role);
@endphp

<div
    x-data="adminProfileDrawer()"
    x-init="init()"
    {{ $attributes->class(['shrink-0']) }}
>
    <button
        type="button"
        @class([
            'flex items-center gap-2 rounded-lg px-1.5 py-1 sm:px-2 sm:py-1.5 text-left transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary/30',
            'hover:bg-slate-100' => ! $chromeTrigger,
            'clinical-chrome-profile-trigger' => $chromeTrigger,
        ])
        @click="openProfileDrawer()"
        :aria-expanded="profileDrawerOpen"
        aria-haspopup="dialog"
        aria-label="Buka profil"
    >
        <span
            @class([
                'flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white ring-2 ring-white shadow-sm',
                $avatarClass,
            ])
        >
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </span>
        <span class="hidden sm:block text-left min-w-0 max-w-[10rem] md:max-w-[12rem]">
            <span class="block text-sm font-semibold leading-tight truncate {{ $profileNameClass }}">{{ $user->name }}</span>
            <span class="block text-xs leading-tight truncate {{ $profileRoleClass }}">{{ $roleLabel }}</span>
        </span>
    </button>

    <template x-teleport="body">
        <div
            x-show="profileDrawerOpen"
            x-cloak
            class="!fixed inset-0 z-[1100]"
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
                    <x-portal-profile-panel embedded :show-logout="$showLogout" :show-landing-link="false" />
                </div>
            </div>
        </div>
    </template>
</div>
