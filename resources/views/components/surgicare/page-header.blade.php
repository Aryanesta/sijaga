@props([
    'title',
    'subtitle' => null,
])

<div {{ $attributes->class(['mb-6']) }}>
    @if ($title)
        <h2 class="text-lg font-semibold text-surgicare-brand-dark">{{ $title }}</h2>
    @endif
    @if ($subtitle)
        <p class="mt-1 text-sm text-rs-text-secondary max-w-3xl">{{ $subtitle }}</p>
    @endif
</div>
