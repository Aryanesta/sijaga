<x-auth-portal-simple-shell title="Verifikasi identitas">
    <form method="POST" action="{{ route('portal.password.forgot.questions.store') }}" class="space-y-5">
        @csrf
        @foreach ($securityQuestions as $key => $label)
            <div class="space-y-1.5">
                <p class="auth-portal-label">{{ $label }}</p>
                <input name="answers[{{ $key }}]" required class="auth-portal-input" />
            </div>
        @endforeach
        <x-input-error :messages="$errors->get('answers')" class="text-xs text-rs-emergency" />
        <button type="submit" class="auth-portal-btn-primary">Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('portal.password.forgot.ticket') }}">
        @csrf
        <button type="submit" class="auth-portal-btn-secondary">
            Buat permintaan bantuan
        </button>
    </form>

    <p class="text-center text-xs text-rs-text-secondary">Atau hubungi admin jika tidak dapat menjawab.</p>
</x-auth-portal-simple-shell>
