<x-auth-portal-shell title="Selamat Datang!">
    <x-auth-session-status class="mb-0" :status="session('status')" />

    <div x-data="{ showPassword: false }" class="flex flex-col gap-6">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div class="space-y-1.5">
                <label for="email" class="auth-portal-label">
                    Username, email, atau nomor RM
                </label>
                <input
                    id="email"
                    type="text"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username, email, atau nomor RM"
                    class="auth-portal-input"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rs-emergency" />
            </div>

            <div class="space-y-1.5">
                <label for="password" class="auth-portal-label">
                    Kata Sandi
                </label>
                <div class="relative">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="auth-portal-input pr-12"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-rs-text-secondary transition hover:text-rs-text-primary"
                        aria-label="Toggle password visibility"
                    >
                        <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rs-emergency" />
            </div>

            <div class="flex items-center justify-between text-sm">
                <label for="remember" class="inline-flex cursor-pointer select-none items-center gap-2.5">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        class="rounded border-rs-border text-rs-primary shadow-sm focus:ring-rs-primary/40 focus:ring-offset-rs-surface"
                    />
                    <span class="text-rs-text-primary">Ingat sesi saya</span>
                </label>
                @if (Route::has('portal.password.forgot'))
                    <a href="{{ route('portal.password.forgot') }}" class="font-medium text-landing-highlight transition hover:text-landing-blue">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <button type="submit" id="btn-login-submit" class="auth-portal-btn-primary">
                Masuk ke SIMRS
            </button>
        </form>

        <a href="{{ url('/') }}" class="auth-portal-btn-secondary">
            Kembali ke Beranda
        </a>
    </div>
</x-auth-portal-shell>
