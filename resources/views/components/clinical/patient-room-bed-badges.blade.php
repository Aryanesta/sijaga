@props([
    'room',
    'bed',
    'badgeClass' => 'border-rs-border bg-white/80',
])

@php
    $pillClass = 'inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold text-rs-text-primary '.$badgeClass;
    $showRoom = filled($room) && $room !== '—';
    $showBed = filled($bed) && $bed !== '—';
@endphp

@if ($showRoom)
    <span class="{{ $pillClass }}">
        Kamar {{ $room }}
    </span>
@endif
@if ($showBed)
    <span class="{{ $pillClass }}">
        Bed {{ $bed }}
    </span>
@endif
