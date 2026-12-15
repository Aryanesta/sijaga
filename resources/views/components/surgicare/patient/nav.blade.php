@props([
    'active' => null,
    'items' => [],
])

@php
    $navItems = collect($items)->reject(fn (array $item): bool => ($item['key'] ?? '') === 'dashboard')->values()->all();
@endphp

<nav
    aria-label="Navigasi Surgicare pasien"
    class="fixed bottom-0 inset-x-0 z-40 border-t border-rs-border/60 bg-white shadow-lg surgicare-patient-nav-safe lg:hidden"
>
    <div class="mx-auto flex max-w-7xl justify-between gap-0.5 px-2 py-1.5">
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
                    class="flex min-h-[44px] min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-1 py-2 text-center text-rs-text-secondary opacity-60 cursor-not-allowed"
                >
                    <svg class="h-5 w-5 shrink-0 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                    <span class="truncate text-xs font-semibold leading-snug">{{ $item['short'] }}</span>
                </button>
            @else
                <a
                    href="{{ route($item['route']) }}"
                    title="{{ $item['label'] }}"
                    @class([
                        'flex min-h-[44px] min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-1 py-2 text-center transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40',
                        'bg-surgicare-brand-mid/15 font-semibold text-surgicare-brand-dark ring-1 ring-surgicare-glass-border' => $isActive,
                        'text-rs-text-secondary hover:bg-white/80 hover:text-rs-text-primary' => ! $isActive,
                    ])
                    @if ($isActive) aria-current="page" @endif
                >
                    @switch($item['key'])
                        @case('dashboard')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                            </svg>
                            @break
                        @case('pre_op')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                            </svg>
                            @break
                        @case('post_op')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @break
                        @case('family')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198a3 3 0 01-4.682 2.72m-11.94 0a9.094 9.094 0 01-3.741-.479 3 3 0 014.682-2.72m-11.94 0a9.094 9.094 0 00-3.741.479 3 3 0 014.682 2.72M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            @break
                        @case('understanding-check')
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/>
                            </svg>
                            @break
                        @default
                            <span class="h-5 w-5 shrink-0" aria-hidden="true"></span>
                    @endswitch
                    <span class="truncate text-xs font-semibold leading-snug">{{ $item['short'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
</nav>
