<section>
    <header class="mb-6">
        <h2 class="text-lg font-semibold text-slate-900">
            Keamanan & Kata Sandi
        </h2>
        <p class="mt-1 text-sm text-slate-600">
            Gunakan kata sandi yang kuat dan unik untuk melindungi akun Anda.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="profile-settings-label">Kata Sandi Saat Ini</label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="profile-settings-input"
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="profile-settings-label">Kata Sandi Baru</label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                class="profile-settings-input"
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="profile-settings-label">Konfirmasi Kata Sandi Baru</label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="profile-settings-input"
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
            <button type="submit" class="profile-btn-primary">
                Simpan Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-emerald-600 font-medium"
                >Kata sandi diperbarui.</p>
            @endif
        </div>
    </form>
</section>
