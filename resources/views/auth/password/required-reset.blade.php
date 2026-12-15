<x-guest-layout :pastel="true">
    <div class="mx-auto w-full max-w-lg">
        <h1 class="text-xl font-bold text-rs-text-primary">Ganti Kata Sandi</h1>
        <p class="mt-2 text-sm text-rs-text-secondary">Anda diminta mengganti kata sandi sebelum melanjutkan.</p>

        <form method="POST" action="{{ route('account.password.required.store') }}" class="mt-6 space-y-4" x-data="{ mode: 'password' }">
            @csrf
            <div class="flex gap-2">
                <button type="button" class="rounded-lg px-3 py-1 text-xs font-semibold border" :class="mode === 'password' ? 'bg-mdp-brand text-white border-mdp-brand' : 'border-slate-200'" @click="mode = 'password'">Kata sandi saat ini</button>
                <button type="button" class="rounded-lg px-3 py-1 text-xs font-semibold border" :class="mode === 'questions' ? 'bg-mdp-brand text-white border-mdp-brand' : 'border-slate-200'" @click="mode = 'questions'">Pertanyaan keamanan</button>
            </div>
            <input type="hidden" name="verification_mode" :value="mode" />

            <div x-show="mode === 'password'">
                <x-portal-password-input
                    name="current_password"
                    id="current_password"
                    label="Kata sandi saat ini"
                    autocomplete="current-password"
                    :required="false"
                />
            </div>

            <div x-show="mode === 'questions'" class="space-y-3">
                @foreach ($securityQuestions as $key => $label)
                    <div>
                        <p class="text-sm font-medium text-rs-text-primary">{{ $label }}</p>
                        <input name="answers[{{ $key }}]" type="text" class="mt-1 w-full rounded-xl border border-rs-border px-3 py-2 text-sm" />
                    </div>
                @endforeach
            </div>

            <x-input-error :messages="$errors->get('current_password')" />
            <x-input-error :messages="$errors->get('answers')" />

            <x-portal-password-confirmation-fields :password-error="$errors->get('password')" />

            <button type="submit" class="w-full rounded-2xl bg-rs-text-primary py-3 text-sm font-semibold text-white">Simpan kata sandi baru</button>
        </form>
    </div>
</x-guest-layout>
