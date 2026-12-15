@props(['variant' => 'surgicare'])

<div class="clinical-patient-portal-ambient pointer-events-none overflow-hidden hidden lg:block" aria-hidden="true">
    <div @class([
        'absolute inset-0',
        'surgicare-patient-portal-background' => $variant === 'surgicare',
        'ansafe-patient-portal-background' => $variant === 'ansafe',
    ])>
        <x-portal-background-decor :variant="$variant" />
    </div>
</div>
