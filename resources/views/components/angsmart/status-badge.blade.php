@props([
    'label',
    'tone' => 'primary',
])

@php
    $classes = match ($tone) {
        'success' => 'bg-rs-success/20 text-rs-accent-dark border-rs-success/40',
        'warning' => 'bg-rs-warning/20 text-rs-warning border-rs-warning/40',
        'emergency' => 'bg-rs-emergency-light text-rs-emergency-dark border-rs-emergency/30',
        'info' => 'bg-angsmart-brand-light/40 text-angsmart-brand-dark border-angsmart-brand/30',
        'purple' => 'bg-purple-100 text-purple-800 border-purple-200',
        default => 'bg-angsmart-brand/10 text-angsmart-brand-dark border-angsmart-brand/20',
    };
@endphp

<span {{ $attributes->class(['inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold', $classes]) }}>
    {{ $label }}
</span>
