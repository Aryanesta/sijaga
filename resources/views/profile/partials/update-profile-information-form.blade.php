@php
    $avatarUrl = filled($user->avatar_path)
        ? \Illuminate\Support\Facades\Storage::url($user->avatar_path)
        : null;
@endphp

<section
    x-data="{
        preview: @js($avatarUrl),
        setPreview(event) {
            const file = event.target.files?.[0];
            if (!file) {
                return;
            }
            this.preview = URL.createObjectURL(file);
        },
    }"
>
    <div class="mb-6 flex flex-col items-center lg:hidden">
        <div class="group relative shrink-0">
            <img
                x-show="preview"
                x-cloak
                :src="preview"
                alt=""
                class="h-20 w-20 rounded-full object-cover ring-4 ring-landing-highlight/20 shadow-md"
            />
            <span
                x-show="!preview"
                class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-landing-highlight to-landing-blue text-2xl font-bold text-white shadow-md ring-4 ring-landing-highlight/20"
            >
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <label
                for="profile-avatar-input"
                class="absolute inset-0 flex cursor-pointer items-center justify-center rounded-full bg-slate-900/0 text-[10px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100 sm:text-xs"
            >
                Ubah foto
            </label>
            <input
                id="profile-avatar-input"
                type="file"
                name="avatar"
                accept="image/*"
                form="profile-information-form"
                class="sr-only"
                @change="setPreview($event)"
            />
        </div>
    </div>

    <header class="mb-6">
        <h2 class="text-lg font-semibold text-slate-900">
            Informasi Pribadi
        </h2>
        <p class="mt-1 text-sm text-slate-600">
            @if ($user->isPatient())
                Perbarui nama dan email Anda.
            @else
                Perbarui nama, email, dan data kepegawaian Anda.
            @endif
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form
        id="profile-information-form"
        method="post"
        action="{{ route('profile.update') }}"
        enctype="multipart/form-data"
        class="space-y-5"
    >
        @csrf
        @method('patch')

        <div>
            <label for="name" class="profile-settings-label">Nama Lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                class="profile-settings-input"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="profile-settings-label">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                class="profile-settings-input"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="text-sm text-slate-700">
                        Alamat email Anda belum diverifikasi.

                        <button form="send-verification" type="submit" class="font-medium text-landing-highlight underline hover:text-landing-blue rounded-md focus:outline-none focus:ring-2 focus:ring-landing-highlight/35">
                            Kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-emerald-600">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        @unless ($user->isPatient())
        <div>
            <label for="license_number" class="profile-settings-label">NIP / ID Pegawai</label>
            <input
                id="license_number"
                name="license_number"
                type="text"
                class="profile-settings-input"
                value="{{ old('license_number', $user->license_number) }}"
                autocomplete="off"
            />
            <x-input-error class="mt-2" :messages="$errors->get('license_number')" />
        </div>

        <div>
            <label for="work_unit" class="profile-settings-label">Jabatan / Ruangan</label>
            <input
                id="work_unit"
                name="work_unit"
                type="text"
                class="profile-settings-input"
                value="{{ old('work_unit', $user->work_unit) }}"
                autocomplete="organization-title"
            />
            <x-input-error class="mt-2" :messages="$errors->get('work_unit')" />
        </div>
        @endunless

        <x-input-error class="mt-2" :messages="$errors->get('avatar')" />

        <div class="flex flex-wrap items-center gap-3 pt-2">
            <button type="submit" class="profile-btn-primary">
                Simpan Perubahan
            </button>
            <button type="reset" class="profile-btn-secondary">
                Batal
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-emerald-600 font-medium"
                >Perubahan disimpan.</p>
            @endif
        </div>
    </form>
</section>
