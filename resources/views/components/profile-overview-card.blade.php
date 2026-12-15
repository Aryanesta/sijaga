@props([
    'user',
])

@php
    use App\Support\Auth\UserProfileDisplay;

    $profileRows = UserProfileDisplay::rows($user);
    $roleLabel = $user->role instanceof \App\Enums\UserRole
        ? $user->role->label()
        : ucfirst((string) $user->role);

    $roleBadgeClasses = match (true) {
        $user->role instanceof \App\Enums\UserRole && $user->role === \App\Enums\UserRole::Superadmin => 'bg-violet-100 text-violet-800 border-violet-200',
        $user->role instanceof \App\Enums\UserRole && $user->role === \App\Enums\UserRole::Nurse => 'bg-sky-100 text-sky-800 border-sky-200',
        $user->role instanceof \App\Enums\UserRole && $user->role === \App\Enums\UserRole::Patient => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $avatarUrl = filled($user->avatar_path)
        ? \Illuminate\Support\Facades\Storage::url($user->avatar_path)
        : null;
@endphp

<div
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
    class="rounded-3xl border border-slate-200/80 bg-white/85 p-6 shadow-[0_10px_30px_rgba(0,0,0,0.04)] backdrop-blur-md"
>
    <div class="flex flex-col items-center text-center">
        <div class="group relative">
            <img
                x-show="preview"
                x-cloak
                :src="preview"
                alt=""
                class="h-28 w-28 rounded-full object-cover ring-4 ring-landing-highlight/20 shadow-md"
            />
            <span
                x-show="!preview"
                class="flex h-28 w-28 items-center justify-center rounded-full bg-gradient-to-br from-landing-highlight to-landing-blue text-3xl font-bold text-white shadow-md ring-4 ring-landing-highlight/20"
            >
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <label
                for="profile-avatar-input"
                class="absolute inset-0 flex cursor-pointer items-center justify-center rounded-full bg-slate-900/0 text-xs font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100"
            >
                Ubah Foto Profil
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

        <p class="mt-4 text-xl font-semibold text-slate-800">
            {{ $user->name }}
        </p>
        <span @class([
            'mt-2 inline-flex rounded-full border px-3 py-1 text-xs font-semibold',
            $roleBadgeClasses,
        ])>
            {{ $roleLabel }}
        </span>
    </div>

    <dl class="mt-6 space-y-3 text-sm">
        @foreach ($profileRows as $row)
            <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50 px-3 py-3">
                <div class="min-w-0 text-left">
                    <dt class="text-xs font-medium text-slate-500">{{ $row['label'] }}</dt>
                    <dd class="font-semibold text-slate-900 break-all">{{ $row['value'] }}</dd>
                </div>
            </div>
        @endforeach
    </dl>

    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button
            type="submit"
            class="w-full rounded-xl bg-rs-emergency px-4 py-3 text-sm font-bold text-white shadow-md transition hover:bg-rs-emergency-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-emergency/40 focus-visible:ring-offset-2 focus-visible:ring-offset-white"
        >
            Keluar
        </button>
    </form>
</div>
