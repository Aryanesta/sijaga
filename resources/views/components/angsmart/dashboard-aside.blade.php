@props([
    'menungguPatients' => [],
])

<div {{ $attributes->class(['h-full flex flex-col min-h-0']) }}>
    <x-angsmart.glass-panel
        title="Pasien Menunggu Tindakan"
        stack-content
        class="flex-1 flex flex-col h-full min-h-0 border-l-4 border-l-rs-emergency"
    >
        @if (count($menungguPatients) > 0)
            <ul class="flex-1 min-h-0 overflow-y-auto space-y-3">
                @foreach ($menungguPatients as $menunggu)
                    <li class="flex items-center justify-between gap-2 text-sm min-w-0">
                        <span class="font-medium text-rs-text-primary truncate min-w-0">{{ $menunggu['name'] }}</span>
                        <x-angsmart.status-badge
                            class="shrink-0"
                            :label="$menunggu['care_status_label']"
                            :tone="$menunggu['care_status_tone']"
                        />
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-sm text-rs-text-secondary flex-1">Tidak ada pasien yang menunggu tindakan saat ini.</p>
        @endif
    </x-angsmart.glass-panel>
</div>
