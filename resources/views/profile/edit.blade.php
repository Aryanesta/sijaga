<x-launcher-layout portal>
    <div
        x-data="{ tab: 'personal' }"
        class="animate-page-enter w-full"
    >
        <nav class="mb-6" aria-label="Navigasi pengaturan profil">
            <a
                href="{{ $profileReturn['url'] }}"
                class="profile-btn-secondary lg:hidden w-full gap-2 sm:w-auto"
            >
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke {{ $profileReturn['label'] }}</span>
            </a>

            <div class="hidden lg:flex items-center text-sm text-rs-text-secondary" aria-label="Breadcrumb">
                <a href="{{ $profileReturn['url'] }}" class="font-medium text-landing-highlight hover:text-landing-blue">{{ $profileReturn['label'] }}</a>
                <span class="mx-2" aria-hidden="true">›</span>
                <span class="font-semibold text-rs-text-primary">Pengaturan Profil</span>
            </div>
        </nav>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="hidden lg:block lg:col-span-4">
                <x-profile-overview-card :user="$user" />
            </div>

            <div class="space-y-4 lg:col-span-8">
            <div class="flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Bagian pengaturan">
                    <button
                        type="button"
                        role="tab"
                        @click="tab = 'personal'"
                        :class="tab === 'personal' ? 'profile-settings-tab profile-settings-tab-active' : 'profile-settings-tab hover:bg-white/60'"
                        :aria-selected="tab === 'personal'"
                    >
                        Informasi Pribadi
                    </button>
                    <button
                        type="button"
                        role="tab"
                        @click="tab = 'security'"
                        :class="tab === 'security' ? 'profile-settings-tab profile-settings-tab-active' : 'profile-settings-tab hover:bg-white/60'"
                        :aria-selected="tab === 'security'"
                    >
                        Keamanan & Kata Sandi
                    </button>
            </div>

            <div x-show="tab === 'personal'" x-cloak role="tabpanel">
                <x-settings-glass-card>
                    @include('profile.partials.update-profile-information-form')
                </x-settings-glass-card>
            </div>

            <div x-show="tab === 'security'" x-cloak role="tabpanel" class="space-y-6">
                <x-settings-glass-card>
                    @include('profile.partials.update-password-form')
                    @include('profile.partials.request-password-reset-link-form')
                </x-settings-glass-card>
            </div>
            </div>
        </div>
    </div>
</x-launcher-layout>
