@php
    $patient = $detail['patient'];
@endphp

<x-surgicare-layout :pageTitle="$detail['page_title']">
    <x-surgicare.monitoring.patient-header
        :patient="$patient"
        :segments="$detail['journey_segments']"
        :current-step-key="$detail['journey_current_step_key']"
    />

    <div class="surgicare-glass-card surgicare-surface mb-6 flex flex-col gap-3 rounded-xl border border-slate-200 px-5 py-4 shadow-sm sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wide text-rs-text-secondary">Progres keseluruhan</p>
            <p class="mt-1 text-lg font-bold text-rs-text-primary">
                {{ $detail['master_checked'] }}/{{ $detail['master_total'] }} item wajib
            </p>
        </div>
        @if ($detail['completed_at'])
            <p class="w-full text-sm text-rs-text-secondary sm:w-auto sm:text-right">
                Selesai pada <span class="font-medium break-words text-rs-text-primary">{{ $detail['completed_at'] }}</span>
            </p>
        @endif
    </div>

    <div class="space-y-4">
        @foreach ($detail['blocks'] as $block)
            <details
                class="group surgicare-glass-card surgicare-surface rounded-xl shadow-sm overflow-hidden"
                @if ($loop->first) open @endif
            >
                <summary class="cursor-pointer px-5 py-4 list-none flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-rs-text-primary">{{ $block['heading'] }}</p>
                        @if (! $block['has_checklist'])
                            <p class="mt-1 text-xs text-rs-text-secondary">Tanpa checklist konfirmasi</p>
                        @endif
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        @if ($block['has_checklist'])
                            <span class="rounded-full border border-surgicare-brand-light/40 bg-surgicare-brand-pale/40 px-2.5 py-0.5 text-xs font-medium text-surgicare-brand-dark">
                                {{ $block['checked_count'] }}/{{ $block['total_count'] }}
                            </span>
                        @endif
                        <span class="text-rs-text-secondary text-sm group-open:rotate-180 transition-transform" aria-hidden="true">▼</span>
                    </div>
                </summary>

                @if ($block['has_checklist'])
                    <ul class="divide-y divide-slate-200 border-t border-slate-200 px-5 pb-4">
                        @foreach ($block['items'] as $item)
                            <li class="flex items-start gap-3 py-3">
                                @if ($item['checked'])
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded border border-rs-success bg-rs-success/10 text-rs-success" aria-hidden="true">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                @else
                                    <span class="mt-0.5 h-5 w-5 shrink-0 rounded border border-slate-200 bg-slate-50" aria-hidden="true"></span>
                                @endif
                                <span class="text-sm text-rs-text-primary">{{ $item['label'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </details>
        @endforeach
    </div>
</x-surgicare-layout>
