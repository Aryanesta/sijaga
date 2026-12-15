<x-auth-portal-simple-shell title="Bantuan admin">
    <p class="text-center text-sm leading-relaxed text-rs-text-secondary">
        Akun belum menyelesaikan pengaturan awal atau tidak dapat diverifikasi. Buat permintaan bantuan untuk admin.
    </p>

    <form method="POST" action="{{ route('portal.password.forgot.ticket') }}" class="space-y-5">
        @csrf
        <div class="space-y-1.5">
            <label for="requester_note" class="auth-portal-label">Catatan (opsional)</label>
            <textarea id="requester_note" name="requester_note" rows="3" class="auth-portal-textarea"></textarea>
        </div>
        <button type="submit" class="auth-portal-btn-primary">Buat permintaan bantuan</button>
    </form>

    <a href="{{ route('login') }}" class="auth-portal-btn-secondary">
        Kembali ke login
    </a>
</x-auth-portal-simple-shell>
