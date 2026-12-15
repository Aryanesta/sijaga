@props([
    'total',
    'unfinished',
    'activePlanPatients',
    'activePlansCount',
])

@php
    $percentOf = static function (int $count, int $totalPatients): int {
        if ($totalPatients <= 0) {
            return 0;
        }

        return (int) round(($count / $totalPatients) * 100);
    };

    $items = [
        [
            'label' => 'Asuhan belum selesai',
            'detail' => 'Pasien dengan status asuhan terkini bukan selesai',
            'count' => (int) $unfinished,
            'countLabel' => 'Pasien',
            'percent' => $percentOf((int) $unfinished, (int) $total),
            'pill' => 'bg-rs-emergency',
            'border' => 'border-rs-emergency/25',
            'bg' => 'bg-rs-emergency/5',
        ],
        [
            'label' => 'Rencana keperawatan aktif',
            'detail' => (int) $activePlansCount.' rencana pada '.(int) $activePlanPatients.' pasien',
            'count' => (int) $activePlanPatients,
            'countLabel' => 'Pasien',
            'percent' => $percentOf((int) $activePlanPatients, (int) $total),
            'pill' => 'bg-rs-success',
            'border' => 'border-rs-success/30',
            'bg' => 'bg-rs-success/10',
        ],
    ];
@endphp

<div {{ $attributes->class(['grid gap-3']) }}>
    @foreach ($items as $item)
        <div @class([
            'rounded-xl border px-4 py-3 shadow-sm transition-shadow hover:shadow-md',
            $item['border'],
            $item['bg'],
        ])>
            <div class="flex items-start gap-3">
                <span @class(['mt-1 h-2 w-8 shrink-0 rounded-full', $item['pill']]) aria-hidden="true"></span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-rs-text-primary leading-snug">{{ $item['label'] }}</p>
                    <p class="mt-0.5 text-xs text-rs-text-secondary leading-snug">{{ $item['detail'] }}</p>
                    <div class="mt-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <span class="text-base font-bold tabular-nums text-rs-text-primary">{{ $item['count'] }} {{ $item['countLabel'] }}</span>
                        <span class="text-sm font-semibold tabular-nums text-angsmart-brand-dark">{{ $item['percent'] }}%</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <p class="text-[11px] text-rs-text-secondary leading-relaxed px-1">
        Persentase dihitung dari total pasien aktif modul. Status asuhan mengacu pada entri asuhan terbaru per pasien pada episode rawat aktif.
    </p>
</div>
