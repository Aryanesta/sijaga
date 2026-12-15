@props([
    'href',
    'label',
    'active' => false,
    'tone' => 'default',
])

<a
    href="{{ $href }}"
    @class([
        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 border-l-2 border-transparent',
        'surgicare-nav-active' => $active,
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
    <span>{{ $label }}</span>
</a>
