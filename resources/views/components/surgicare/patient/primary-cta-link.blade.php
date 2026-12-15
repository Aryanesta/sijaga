@props([
    'href',
    'label',
])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-surgicare-brand-mid px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-surgicare-brand-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-surgicare-brand-mid/40 sm:w-auto',
    ]) }}
>
    {{ $label }}
</a>
