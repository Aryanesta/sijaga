@props([
    'label',
    'value',
    'tone' => 'primary',
    'stagger' => '',
    'iconVariant' => null,
    'neutralValue' => false,
])

@php
    $riskTones = ['success', 'warning', 'emergency'];
    $isRiskTone = in_array($tone, $riskTones, true);

    $accentClasses = [
        'primary' => 'border-l-surgicare-brand',
        'accent' => 'border-l-sky-500',
        'success' => 'border-l-emerald-500',
        'warning' => 'border-l-amber-500',
        'emergency' => 'border-l-red-500',
        'purple' => 'border-l-purple-500',
    ];
    $valueTextClasses = [
        'primary' => 'text-slate-900',
        'accent' => 'text-slate-900',
        'success' => 'text-ansafe-stat-low-text',
        'warning' => 'text-ansafe-stat-medium-text',
        'emergency' => 'text-ansafe-stat-high-text',
        'purple' => 'text-slate-900',
    ];
    $accentClass = $accentClasses[$tone] ?? $accentClasses['primary'];
    $valueTextClass = $valueTextClasses[$tone] ?? $valueTextClasses['primary'];
    if ($neutralValue) {
        $valueTextClass = 'text-slate-900';
    }
    $numericValue = (int) $value;

    $iconWrapperClass = 'flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600';
    if ($isRiskTone && $tone === 'emergency') {
        $iconWrapperClass = 'flex h-12 w-12 items-center justify-center rounded-xl border border-red-200 bg-red-50 text-ansafe-stat-high-text';
    } elseif ($isRiskTone && $tone === 'warning') {
        $iconWrapperClass = 'flex h-12 w-12 items-center justify-center rounded-xl border border-amber-200 bg-amber-50 text-ansafe-stat-medium-text';
    } elseif ($isRiskTone && $tone === 'success') {
        $iconWrapperClass = 'flex h-12 w-12 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 text-ansafe-stat-low-text';
    } elseif ($tone === 'primary') {
        $iconWrapperClass = 'flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-surgicare-brand-dark';
    }
@endphp

<div
    x-data="surgicareStatCount({{ $numericValue }})"
    {{ $attributes->class([
        'group relative overflow-hidden rounded-xl p-4 sm:p-5 shadow-sm min-h-[112px]',
        'surgicare-surface border surgicare-stat-card-neutral border-l-4',
        'animate-element',
        $stagger,
        $accentClass,
    ]) }}
>
    <div class="relative z-10 pr-14 sm:pr-16">
        <p class="text-sm font-medium leading-snug text-slate-600">{{ $label }}</p>
        <p
            @class([
                'mt-1.5 text-3xl sm:text-4xl font-bold tabular-nums tracking-tight',
                $valueTextClass,
            ])
            x-text="displayValue"
        >{{ $numericValue }}</p>
    </div>

    <div
        class="pointer-events-none absolute top-3.5 right-3.5 select-none"
        aria-hidden="true"
    >
        <div @class([$iconWrapperClass])>
            @if ($iconVariant)
                <x-ansafe.stat-icon :variant="$iconVariant" />
            @else
                <div class="flex h-7 w-7 shrink-0 items-center justify-center [&_svg]:h-6 [&_svg]:w-6 [&_svg]:shrink-0">
                    {{ $icon ?? '' }}
                </div>
            @endif
        </div>
    </div>
</div>
