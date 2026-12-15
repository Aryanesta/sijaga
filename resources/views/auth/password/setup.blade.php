<x-auth-portal-simple-shell title="Atur Kata Sandi Akun">
    <p class="text-center text-sm leading-relaxed text-rs-text-secondary">
        Buat kata sandi baru dan pilih tiga pertanyaan keamanan (hanya sekali).
    </p>

    <form method="POST" action="{{ route('account.password.setup.store') }}" class="space-y-5">
        @csrf

        <x-portal-password-confirmation-fields
            :password-error="$errors->get('password')"
            :auth-portal-fields="true"
        />

        <x-portal-password-setup-questions
            :question-catalog="$questionCatalog"
            :auth-portal-fields="true"
        />
        <x-input-error :messages="$errors->get('questions')" class="text-xs text-rs-emergency" />

        <button type="submit" class="auth-portal-btn-primary">Simpan kata sandi</button>
    </form>
</x-auth-portal-simple-shell>
