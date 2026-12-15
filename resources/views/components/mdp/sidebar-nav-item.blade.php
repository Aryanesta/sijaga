@props([
    'href',
    'label',
    'active' => false,
    'tone' => 'default',
    'badge' => null,
])

<a
    href="{{ $href }}"
    @class([
        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 border-l-2 border-transparent',
        'mdp-nav-active' => $active,
        'clinical-sidebar-nav-launcher' => ! $active && $tone === 'launcher',
    ])
>
    <svg
        class="h-7 w-7 shrink-0"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="1.75"
        aria-hidden="true"
    >
        {{ $icon }}
    </svg>
    <span class="flex-1">{{ $label }}</span>
    @if (is_numeric($badge) && (int) $badge > 0)
        <span class="clinical-sidebar-badge inline-flex min-w-[1.25rem] items-center justify-center rounded-full px-1.5 py-0.5 text-[10px] font-bold">
            {{ (int) $badge }}
        </span>
    @endif
</a>
