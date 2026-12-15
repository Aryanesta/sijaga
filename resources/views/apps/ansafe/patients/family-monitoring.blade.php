@php
    $educationHistoryColumns = array_fill(0, 5, ['headerClass' => '', 'cellClass' => '']);
    $teachBackColumns = array_fill(0, 5, ['headerClass' => '', 'cellClass' => '']);
@endphp

<x-ansafe-layout pageTitle="Monitoring Edukasi Keluarga">
    <x-ansafe.patient-header-card :patient="$patient" class="mb-6 animate-element animate-delay-100" />

    <div
        x-data="{
            tab: 'riwayat',
            isTabLoading: false,
            switchTab(next) {
                if (this.tab === next) {
                    return;
                }
                this.isTabLoading = true;
                this.tab = next;
                setTimeout(() => { this.isTabLoading = false; }, 150);
            },
        }"
        class="space-y-6 animate-element animate-delay-200"
    >
        <div class="border-b border-amber-200/60 flex gap-6">
            <button
                type="button"
                @click="switchTab('riwayat')"
                :class="tab === 'riwayat' ? 'border-ansafe-brand text-ansafe-brand-dark font-semibold' : 'border-transparent text-rs-text-secondary'"
                class="pb-3 text-sm border-b-2 transition-colors"
            >
                Riwayat Edukasi
            </button>
            <button
                type="button"
                @click="switchTab('rekap')"
                :class="tab === 'rekap' ? 'border-ansafe-brand text-ansafe-brand-dark font-semibold' : 'border-transparent text-rs-text-secondary'"
                class="pb-3 text-sm border-b-2 transition-colors"
            >
                Rekap Monitoring
            </button>
        </div>

        <div x-show="tab === 'riwayat'" x-cloak>
            <x-ansafe.page-header title="Riwayat Edukasi" />

            <x-ansafe.table-shell class="mb-8">
                <x-slot:colgroup>
                    <colgroup>
                        <col class="ansafe-col-date" />
                        <col class="ansafe-col-text" />
                        <col class="ansafe-col-media" />
                        <col class="ansafe-col-text" />
                        <col class="ansafe-col-status" />
                    </colgroup>
                </x-slot:colgroup>
                <x-slot:head>
                    <tr>
                        <th class="ansafe-table-th font-semibold">Tanggal &amp; Waktu</th>
                        <th class="ansafe-table-th font-semibold">Jenis Edukasi</th>
                        <th class="ansafe-table-th font-semibold">Media</th>
                        <th class="ansafe-table-th font-semibold">Yang Mengakses</th>
                        <th class="ansafe-table-th font-semibold">Status</th>
                    </tr>
                </x-slot:head>
                <x-slot:body>
                    <x-ansafe.table-skeleton x-show="isTabLoading" :columns="$educationHistoryColumns" :rows="4" x-cloak />
                    <tbody x-show="!isTabLoading" x-cloak>
                        @forelse ($educationHistory as $row)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <x-ansafe.table-cell :value="$row['datetime']" class="text-rs-text-secondary" />
                                <x-ansafe.table-cell :value="$row['type']" class="font-medium text-rs-text-primary" />
                                <td class="ansafe-table-td truncate max-w-0" title="{{ $row['media_label'] }}">
                                    <span @class([
                                        'inline-flex items-center gap-1.5 text-xs font-semibold truncate max-w-full',
                                        'text-ansafe-brand-dark' => $row['media'] === 'video',
                                        'text-ansafe-stat-high-text' => $row['media'] === 'pdf',
                                    ])>
                                        {{ $row['media_label'] }}
                                    </span>
                                </td>
                                <x-ansafe.table-cell :value="$row['accessed_by']" />
                                <td class="ansafe-table-td truncate max-w-0" title="{{ $row['status'] }}">
                                    <span class="inline-flex items-center gap-1 text-ansafe-stat-low-text font-medium truncate max-w-full">
                                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="ansafe-table-td py-8 text-center text-rs-text-secondary !max-w-none whitespace-normal">Belum ada riwayat edukasi untuk pasien ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-slot:body>
            </x-ansafe.table-shell>

            <x-ansafe.page-header title="Monitoring Teach-Back" />

            <x-ansafe.table-shell>
                <x-slot:colgroup>
                    <colgroup>
                        <col class="ansafe-col-date" />
                        <col class="ansafe-col-text" />
                        <col class="ansafe-col-text" />
                        <col class="ansafe-col-text" />
                        <col class="ansafe-col-status" />
                    </colgroup>
                </x-slot:colgroup>
                <x-slot:head>
                    <tr>
                        <th class="ansafe-table-th font-semibold">Tanggal</th>
                        <th class="ansafe-table-th font-semibold">Materi yang Diberikan</th>
                        <th class="ansafe-table-th font-semibold">Respon Keluarga</th>
                        <th class="ansafe-table-th font-semibold">Perawat</th>
                        <th class="ansafe-table-th font-semibold">Status</th>
                    </tr>
                </x-slot:head>
                <x-slot:body>
                    <x-ansafe.table-skeleton x-show="isTabLoading" :columns="$teachBackColumns" :rows="3" x-cloak />
                    <tbody x-show="!isTabLoading" x-cloak>
                        @forelse ($teachBackRows as $row)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <x-ansafe.table-cell :value="$row['date']" class="text-rs-text-secondary" />
                                <x-ansafe.table-cell :value="$row['material']" class="font-medium text-rs-text-primary" />
                                <td class="ansafe-table-td truncate max-w-0" title="{{ $row['family_response'] }}">
                                    <span @class([
                                        'font-medium truncate block',
                                        'text-ansafe-stat-low-text' => $row['response_tone'] === 'success',
                                        'text-ansafe-stat-high-text' => $row['response_tone'] === 'emergency',
                                    ])>{{ $row['family_response'] }}</span>
                                </td>
                                <x-ansafe.table-cell :value="$row['nurse']" />
                                <td class="ansafe-table-td truncate max-w-0" title="{{ $row['status'] }}">
                                    @if ($row['status_tone'] === 'success')
                                        <span class="inline-flex items-center gap-1 text-ansafe-stat-low-text font-medium truncate max-w-full">
                                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            {{ $row['status'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-ansafe-stat-medium-text font-medium truncate max-w-full">
                                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01"/></svg>
                                            {{ $row['status'] }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="ansafe-table-td py-8 text-center text-rs-text-secondary !max-w-none whitespace-normal">Belum ada data teach-back.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-slot:body>
            </x-ansafe.table-shell>
        </div>

        <div x-show="tab === 'rekap'" x-cloak>
            <x-ansafe.page-header title="Rekap checklist keluarga" subtitle="Progres pengisian checklist Family Monitoring pada episode rawat inap aktif." />

            <x-ansafe.glass-panel class="p-6 space-y-6 max-w-xl">
                @php
                    $status = $monitoringSummary['status'] ?? 'not_started';
                    $percent = (int) ($monitoringSummary['percent'] ?? 0);
                    $checked = (int) ($monitoringSummary['checked'] ?? 0);
                    $total = (int) ($monitoringSummary['total'] ?? 0);
                    $label = $monitoringSummary['label'] ?? 'Belum dimulai';
                @endphp

                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-rs-text-secondary">Status</p>
                        <p @class([
                            'text-2xl font-bold mt-1',
                            'text-ansafe-stat-low-text' => $status === 'complete',
                            'text-ansafe-stat-medium-text' => $status === 'in_progress',
                            'text-rs-text-secondary' => $status === 'not_started',
                        ])>{{ $label }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-rs-text-secondary">Item tercentang</p>
                        <p class="text-3xl font-bold text-ansafe-brand-dark tabular-nums">{{ $checked }}<span class="text-lg text-rs-text-secondary">/{{ $total }}</span></p>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-xs text-rs-text-secondary mb-1">
                        <span>Progres</span>
                        <span class="font-semibold tabular-nums">{{ $percent }}%</span>
                    </div>
                    <div class="h-3 rounded-full bg-slate-200/80 overflow-hidden">
                        <div
                            class="h-full rounded-full bg-gradient-to-r from-ansafe-brand to-ansafe-brand-dark transition-all"
                            style="width: {{ $percent }}%"
                        ></div>
                    </div>
                </div>

                <p class="text-sm text-rs-text-secondary leading-relaxed">
                    Data mengikuti admission aktif pasien. Keluarga mengisi checklist melalui portal pasien ANSafe.
                </p>
            </x-ansafe.glass-panel>
        </div>
    </div>
</x-ansafe-layout>
