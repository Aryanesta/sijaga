@props([
    'title' => null,
    'subtitle' => null,
    'showDate' => false,
    'subtitleOnly' => false,
])

<div {{ $attributes->class(['mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div>
        @if ($title && ! $subtitleOnly)
            <h1 class="text-2xl font-bold text-angsmart-brand-dark">{{ $title }}</h1>
        @endif
        @if ($subtitle)
            <p @class([
                'text-sm text-rs-text-secondary max-w-3xl',
                'mt-1' => $title && ! $subtitleOnly,
            ])>{{ $subtitle }}</p>
        @endif
    </div>
    @if ($showDate)
        <p class="text-sm text-rs-text-secondary">{{ now()->translatedFormat('d F Y') }}</p>
    @endif
</div>
