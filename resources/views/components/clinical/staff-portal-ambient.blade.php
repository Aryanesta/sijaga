@props(['variant' => 'surgicare'])

@php
    $variant = in_array($variant, ['surgicare', 'ansafe', 'angsmart', 'mdp', 'nurse'], true) ? $variant : 'surgicare';
@endphp

<div
    {{ $attributes->class([
        'clinical-staff-portal-ambient pointer-events-none overflow-hidden z-0 hidden md:block',
        'clinical-staff-portal-ambient--'.$variant,
    ]) }}
    aria-hidden="true"
>
    <div class="portal-bg" aria-hidden="true"></div>
    <div class="portal-dot-grid" aria-hidden="true"></div>
    <x-portal-background-decor :variant="$variant" />
</div>
