@props([
    'title' => null,
    'subtitle' => null,
    'subtitleOnly' => false,
])

<div {{ $attributes->class(['mb-6']) }}>
    @if ($title && ! $subtitleOnly)
        <h2 class="text-2xl font-bold text-ansafe-brand-dark">{{ $title }}</h2>
    @endif
    @if ($subtitle)
        <p @class([
            'text-sm text-rs-text-secondary max-w-3xl',
            'mt-1' => $title && ! $subtitleOnly,
        ])>{{ $subtitle }}</p>
    @endif
</div>
