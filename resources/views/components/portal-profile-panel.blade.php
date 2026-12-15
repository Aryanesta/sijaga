@props([
    'embedded' => false,
    'showLogout' => true,
    'showLandingLink' => true,
])

@php
    use App\Support\Auth\UserProfileDisplay;

    $user = Auth::user();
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

    $settingsLinkClasses = 'inline-flex h-9 w-9 items-center justify-center rounded-xl border border-landing-highlight/25 bg-white text-landing-highlight transition hover:bg-landing-highlight/5 hover:text-landing-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-landing-highlight/35';

    $rowIcons = [
        'NIP / ID Pegawai' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-5m-4 0V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1m-4 0h4" />',
        'No. RM' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-5m-4 0V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1m-4 0h4" />',
        'Email' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />',
        'Jabatan / Ruangan' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />',
        'Kamar / Bed' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />',
    ];
    $defaultIcon = $rowIcons['Email'];
@endphp

@if (! $embedded)
    <aside {{ $attributes->class(['w-full shrink-0 lg:w-80 xl:w-96 hidden lg:block']) }}>
@endif

    <div @class([
        'rounded-3xl border border-white/60 bg-white/85 p-5 sm:p-6 shadow-[0_20px_40px_rgba(0,0,0,0.06)] backdrop-blur-md',
        $embedded ? 'border-slate-200/80 shadow-none rounded-none border-0 bg-transparent p-0' : '',
    ])>
        @if (! $embedded)
            <div class="mb-6 flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-slate-900">Profil</h2>
                <a
                    href="{{ route('profile.edit') }}"
                    class="{{ $settingsLinkClasses }}"
                    aria-label="Pengaturan profil"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </a>
            </div>
        @endif

        <div class="flex flex-col items-center text-center">
            <span class="flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-landing-highlight to-landing-blue text-3xl font-bold text-white shadow-md ring-4 ring-landing-highlight/20">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <p class="mt-4 text-lg font-bold uppercase tracking-tight text-[#0F172A]">
                {{ $user->name }}
            </p>
            <span @class([
                'mt-2 inline-flex rounded-full border px-3 py-1 text-xs font-semibold',
                $roleBadgeClasses,
            ])>
                {{ $roleLabel }}
            </span>
            @if ($embedded)
                <a
                    href="{{ route('profile.edit') }}"
                    class="{{ $settingsLinkClasses }} mt-4"
                    aria-label="Pengaturan profil"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </a>
            @endif
        </div>

        <dl class="mt-6 space-y-3 text-sm">
            @foreach ($profileRows as $row)
                @php
                    $iconPath = $rowIcons[$row['label']] ?? $defaultIcon;
                @endphp
                <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50 px-3 py-3">
                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-slate-500 shadow-sm" aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                            {!! $iconPath !!}
                        </svg>
                    </span>
                    <div class="min-w-0 text-left">
                        <dt class="text-xs font-medium text-slate-500">{{ $row['label'] }}</dt>
                        <dd class="font-semibold text-slate-900 break-all">{{ $row['value'] }}</dd>
                    </div>
                </div>
            @endforeach
        </dl>

        @if ($showLandingLink || $showLogout)
            <div class="mt-6 flex flex-col gap-3">
                @if ($showLandingLink)
                    <a
                        href="{{ url('/') }}"
                        class="landing-glossy-cta-hero w-full justify-center px-4 py-3 text-sm"
                    >
                        Beranda
                    </a>
                @endif

                @if ($showLogout)
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-rs-emergency px-4 py-3 text-sm font-bold text-white shadow-md transition hover:bg-rs-emergency-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-emergency/40 focus-visible:ring-offset-2 focus-visible:ring-offset-white"
                        >
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

@if (! $embedded)
    </aside>
@endif
