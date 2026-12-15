@props([
    'href',
    'label',
    'icon',
])

@php
    $iconRingClasses = match ($icon) {
        'surgicare' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'angsmart' => 'bg-sky-50 text-sky-600 ring-sky-100',
        'ansafe' => 'bg-orange-50 text-[#FF9800] ring-orange-100',
        'patients' => 'bg-violet-50 text-violet-600 ring-violet-100',
        'nurses' => 'bg-slate-100 text-slate-700 ring-slate-200',
        default => 'bg-slate-50 text-slate-600 ring-slate-100',
    };
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'portal-module-card group relative flex aspect-square flex-col items-center justify-center gap-3 sm:gap-4 overflow-hidden rounded-2xl p-4 sm:p-6 focus:outline-none focus-visible:ring-2 focus-visible:ring-landing-highlight/40 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-100',
    ]) }}
>
    <div
        @class([
            'flex h-[4.5rem] w-[4.5rem] sm:h-20 sm:w-20 shrink-0 items-center justify-center rounded-full ring-1 transition duration-300 group-hover:scale-105',
            $iconRingClasses,
        ])
    >
        @include('components.icons.'.$icon, ['class' => 'h-11 w-11 text-current'])
    </div>

    <p class="w-full text-center text-sm sm:text-base font-bold uppercase tracking-wide leading-tight text-slate-800">
        {{ $label }}
    </p>
</a>
