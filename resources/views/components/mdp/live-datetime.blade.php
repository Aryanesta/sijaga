@props([
    'compact' => false,
    'chrome' => false,
])

@php
    $shellClasses = $chrome
        ? 'rounded-xl border shadow-sm clinical-live-datetime-chrome'
        : 'rounded-xl bg-white border border-slate-200 shadow-sm';
    $dateClasses = $chrome
        ? 'text-xs font-medium leading-snug clinical-live-datetime-chrome-muted'
        : 'text-xs text-slate-500 font-medium leading-snug';
    $pillClasses = $chrome
        ? 'text-xs font-semibold px-2 py-0.5 rounded-full border shrink-0 clinical-live-datetime-chrome-pill'
        : 'bg-slate-100 text-slate-700 text-xs font-semibold px-2 py-0.5 rounded-full border border-slate-200 shrink-0';
@endphp

<div x-data="ansafeLiveDatetime()" {{ $attributes }}>
    @if ($compact)
        <div class="{{ $shellClasses }} px-4 py-2.5 flex flex-col items-stretch gap-1.5 w-full">
            <time
                class="font-mono text-base font-semibold tracking-wide tabular-nums"
                aria-live="polite"
                x-text="digitalTimeLabel()"
            ></time>
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 min-w-0">
                <p
                    class="{{ $dateClasses }} text-left line-clamp-2 min-w-0"
                    x-text="dateLabel()"
                ></p>
                <span
                    class="{{ $pillClasses }}"
                    x-text="shiftLabel()"
                ></span>
            </div>
        </div>
    @else
        <div class="{{ $shellClasses }} px-5 py-3 flex flex-row items-center justify-between gap-3">
            <time
                class="font-mono text-base sm:text-lg font-semibold tracking-wide tabular-nums shrink-0"
                aria-live="polite"
                x-text="digitalTimeLabel()"
            ></time>

            <div class="flex flex-col items-end gap-1.5 min-w-0 max-w-[55%] sm:max-w-none shrink">
                <p
                    class="{{ $dateClasses }} text-right line-clamp-2"
                    x-text="dateLabel()"
                ></p>
                <span
                    class="{{ $pillClasses }}"
                    x-text="shiftLabel()"
                ></span>
            </div>
        </div>
    @endif
</div>
