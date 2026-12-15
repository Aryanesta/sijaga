@props([
    'active' => null,
    'items' => [],
])

@php
    $user = auth()->user();
    $nameParts = preg_split('/\s+/', trim($user?->name ?? ''));
    $initials = strtoupper(substr($nameParts[0] ?? 'P', 0, 1).substr($nameParts[1] ?? '', 0, 1));
    $navItems = collect($items)->reject(fn (array $item): bool => ($item['key'] ?? '') === 'dashboard')->values()->all();
@endphp

<div class="hidden lg:block">
    <div class="surgicare-patient-pill-nav">
        @foreach ($navItems as $item)
            @php
                $isActive = $active === $item['key'];
                $isLocked = ! empty($item['locked']);
            @endphp

            @if ($isLocked)
                <button
                    type="button"
                    @click="window.surgicarePatientNavLockAlert?.(@js($item['lock_message']))"
                    title="{{ $item['lock_message'] }}"
                    aria-disabled="true"
                    aria-label="{{ $item['label'] }} — {{ $item['lock_message'] }}"
                    class="surgicare-patient-pill-nav-item surgicare-patient-pill-nav-item-locked"
                >
                    {{ $item['label'] }}
                </button>
            @else
                <a
                    href="{{ route($item['route']) }}"
                    title="{{ $item['label'] }}"
                    @class([
                        'surgicare-patient-pill-nav-item',
                        'surgicare-patient-pill-nav-item-active' => $isActive,
                    ])
                    @if ($isActive) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach
    </div>
</div>
