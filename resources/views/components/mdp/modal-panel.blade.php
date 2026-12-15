@props([
    'maxWidth' => 'max-w-lg',
])

<div
    {{ $attributes->class([
        'relative z-10 w-full mdp-glass-card rounded-xl border border-slate-200 shadow-lg p-6 max-h-[90vh] overflow-y-auto',
        $maxWidth,
    ]) }}
    @click.stop
>
    {{ $slot }}
</div>
