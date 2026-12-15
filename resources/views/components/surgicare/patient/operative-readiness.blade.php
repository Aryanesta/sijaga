@props([
    'readiness',
    'embedded' => false,
])

<div {{ $attributes->class([$embedded ? '' : 'mx-auto max-w-lg']) }}>
    <x-surgicare.patient.readiness-segmented-progress :progress="$readiness['progress']" />
</div>
