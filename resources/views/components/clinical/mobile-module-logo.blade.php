@props(['label'])

<span
    {{ $attributes->class(['clinical-sidebar-icon-tile flex h-9 w-9 shrink-0 items-center justify-center rounded-xl p-1']) }}
    role="img"
    aria-label="{{ $label }}"
>
    {{ $slot }}
</span>
