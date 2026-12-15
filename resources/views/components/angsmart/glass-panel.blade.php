@props([
    'title' => null,
    'stackContent' => false,
])

<div {{ $attributes->class(['angsmart-glass-card angsmart-surface p-5 shadow-sm rounded-xl']) }}>
    @if ($title)
        <h3 class="relative z-10 font-semibold text-rs-text-primary mb-4 shrink-0">{{ $title }}</h3>
    @endif
    <div @class([
        'relative z-10',
        'flex-1 min-h-0 flex flex-col' => $stackContent,
    ])>
        {{ $slot }}
    </div>
</div>
