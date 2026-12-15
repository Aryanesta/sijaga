@props([
    'href',
    'label',
    'tone' => 'warning',
    'subtitle' => null,
])

<a href="{{ $href }}" class="inline-flex flex-col gap-0.5 rounded-lg cursor-pointer hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-rs-primary" title="Lihat detail">
    <x-surgicare.status-badge :label="$label" :tone="$tone" />
    @if ($subtitle)
        <span class="text-xs text-rs-text-secondary">{{ $subtitle }}</span>
    @endif
</a>
