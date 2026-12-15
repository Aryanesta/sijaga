<x-auth-portal-simple-shell title="Lupa kata sandi">
    <p class="text-center text-sm leading-relaxed text-rs-text-secondary">
        Masukkan username atau No. RM akun portal Anda.
    </p>

    @if (session('ticket_reference'))
        <p class="rounded-xl bg-emerald-50 px-3 py-2 text-center text-sm text-emerald-800">
            Permintaan dibuat. Nomor tiket: <strong>{{ session('ticket_reference') }}</strong>
        </p>
    @endif

    <form method="POST" action="{{ route('portal.password.forgot.username') }}" class="space-y-5">
        @csrf
        <div class="space-y-1.5">
            <label for="username" class="auth-portal-label">Username / No. RM</label>
            <input id="username" name="username" required autofocus class="auth-portal-input" />
            <x-input-error :messages="$errors->get('username')" class="mt-1 text-xs text-rs-emergency" />
        </div>
        <button type="submit" class="auth-portal-btn-primary">Lanjut</button>
    </form>

    <a href="{{ route('login') }}" class="auth-portal-btn-secondary">
        Kembali ke login
    </a>
</x-auth-portal-simple-shell>
