<x-mdp-layout pageTitle="Tindakan kata sandi perawat" module="nurses">
    <div
        x-data="integrationPasswordAttention(@js($rows), @js(array_merge($api, ['isSuperAdmin' => auth()->user()?->isSuperAdmin() ?? false])))"
        x-init="init()"
        class="flex flex-1 flex-col min-h-0 min-h-[calc(100vh-12rem)] gap-4 animate-element animate-delay-100"
    >
        <p x-show="loading" x-cloak class="text-sm text-rs-text-secondary" aria-live="polite">Memuat data tindakan kata sandi perawat…</p>
        <p x-show="loadError" x-cloak class="text-sm text-red-600" aria-live="assertive" x-text="loadError"></p>

        <div class="flex flex-1 flex-col min-h-0 gap-3">
            @include('integration.partials.password-attention-table')
        </div>

        @include('integration.partials.password-credential-modal')
    </div>
</x-mdp-layout>
