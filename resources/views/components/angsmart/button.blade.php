@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $variantClasses = match ($variant) {
        'primary' => 'angsmart-btn-primary',
        'secondary' => 'angsmart-btn-secondary',
        'outline' => 'angsmart-btn-outline',
        default => 'angsmart-btn-primary',
    };
    $baseClasses = 'block w-full rounded-xl px-4 py-3 text-sm font-semibold text-center';
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->class([$baseClasses, $variantClasses]) }}
    >{{ $slot }}</a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->class([$baseClasses, $variantClasses]) }}
    >{{ $slot }}</button>
@endif
