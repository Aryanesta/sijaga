<section class="space-y-5 border-t border-slate-100 pt-6">
    <header>
        <h3 class="text-base font-semibold text-slate-900">
            Lupa kata sandi saat ini?
        </h3>
        <p class="mt-1 text-sm text-slate-600">
            Kami akan mengirim tautan reset ke email akun Anda. Buka tautan tersebut untuk memilih kata sandi baru.
        </p>
    </header>

    <div>
        <p class="profile-settings-label">Email penerima</p>
        <p class="mt-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-medium text-slate-900 break-all">
            {{ $user->email }}
        </p>
    </div>

    <form method="post" action="{{ route('profile.password-reset-link') }}" class="flex flex-wrap items-center gap-3">
        @csrf
        <button type="submit" class="profile-btn-secondary">
            Kirim link ke email
        </button>

        @if (session('status') === 'password-reset-link-sent')
            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 4000)"
                class="text-sm font-medium text-emerald-600"
            >
                Tautan reset telah dikirim. Periksa kotak masuk email Anda.
            </p>
        @endif
    </form>

    <x-input-error :messages="$errors->get('email')" class="mt-2" />

    @if ($user->isPortalCredentialSubject())
        <div class="rounded-xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm text-slate-600">
            <p class="font-medium text-slate-800">Alternatif untuk akun portal</p>
            <p class="mt-1">
                Anda juga dapat mereset kata sandi melalui pertanyaan keamanan atau membuat tiket dukungan.
            </p>
            <a
                href="{{ route('portal.password.forgot') }}"
                class="mt-2 inline-flex font-semibold text-rs-primary hover:text-rs-primary-dark"
            >
                Reset via pertanyaan keamanan
            </a>
        </div>
    @endif
</section>
