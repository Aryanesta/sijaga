<x-auth-portal-simple-shell title="Atur kata sandi baru">
    <form method="POST" action="{{ route('portal.password.forgot.reset.store') }}" class="space-y-5">
        @csrf
        <x-portal-password-confirmation-fields
            :password-error="$errors->get('password')"
            confirmation-label="Konfirmasi"
            :auth-portal-fields="true"
        />
        <button type="submit" class="auth-portal-btn-primary">Simpan</button>
    </form>
</x-auth-portal-simple-shell>
