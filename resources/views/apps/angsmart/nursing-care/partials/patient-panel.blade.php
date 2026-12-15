<div x-data="{ activeTab: @js($activeTab) }" class="relative z-0 animate-element animate-delay-100">
    <x-angsmart.patient-header-card :patient="$patient" class="mb-6" />

    <nav class="flex flex-wrap gap-4 border-b border-rs-border mb-6" aria-label="Tab navigasi asuhan keperawatan">
        <button
            type="button"
            @click="activeTab = 'input'"
            :class="activeTab === 'input'
                ? 'border-angsmart-brand text-angsmart-brand-dark'
                : 'border-transparent text-rs-text-secondary hover:text-rs-text-primary'"
            class="pb-3 text-sm font-semibold border-b-2 -mb-px transition-colors"
        >
            Input Asuhan
        </button>
        <button
            type="button"
            @click="activeTab = 'monitoring'"
            :class="activeTab === 'monitoring'
                ? 'border-angsmart-brand text-angsmart-brand-dark'
                : 'border-transparent text-rs-text-secondary hover:text-rs-text-primary'"
            class="pb-3 text-sm font-semibold border-b-2 -mb-px transition-colors"
        >
            Monitoring
        </button>
        <button
            type="button"
            @click="activeTab = 'history'"
            :class="activeTab === 'history'
                ? 'border-angsmart-brand text-angsmart-brand-dark'
                : 'border-transparent text-rs-text-secondary hover:text-rs-text-primary'"
            class="pb-3 text-sm font-semibold border-b-2 -mb-px transition-colors"
        >
            Riwayat
        </button>
    </nav>

    <div x-show="activeTab === 'input'" x-cloak>
        <div
            x-data="angsmartNursingCareForm(@js(old('care_actions', '')))"
            class="grid grid-cols-1 xl:grid-cols-2 gap-6"
        >
            <x-angsmart.glass-panel>
                <h3 class="font-semibold text-rs-text-primary mb-4">Input Tindakan Keperawatan</h3>
                <form method="POST" action="{{ route('apps.angsmart.patients.nursing-care.store', $patientSlug) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="action_type_{{ $patientSlug }}" class="block text-sm font-medium mb-1">Jenis Tindakan</label>
                        <input
                            id="action_type_{{ $patientSlug }}"
                            type="text"
                            name="care_actions"
                            x-model="actionType"
                            list="action_type_suggestions_{{ $patientSlug }}"
                            required
                            maxlength="5000"
                            placeholder="Masukkan jenis tindakan..."
                            class="w-full rounded-xl border-rs-border text-sm @error('care_actions') border-rs-emergency @enderror"
                        />
                        <datalist id="action_type_suggestions_{{ $patientSlug }}">
                            @foreach ($actionTypes as $type)
                                <option value="{{ $type }}"></option>
                            @endforeach
                        </datalist>
                        @error('care_actions')
                            <p class="mt-1 text-sm text-rs-emergency">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="action_date_{{ $patientSlug }}" class="block text-sm font-medium mb-1">Tanggal</label>
                        <input id="action_date_{{ $patientSlug }}" type="date" x-model="actionDate" class="w-full rounded-xl border-rs-border text-sm" />
                    </div>
                    <div>
                        <label for="shift_{{ $patientSlug }}" class="block text-sm font-medium mb-1">Shift</label>
                        <select id="shift_{{ $patientSlug }}" name="shift" x-model="shift" class="w-full rounded-xl border-rs-border text-sm">
                            <option value="pagi">Pagi</option>
                            <option value="siang">Siang</option>
                            <option value="malam">Malam</option>
                        </select>
                    </div>
                    <div>
                        <p class="block text-sm font-medium mb-2">Status</p>
                        <div class="flex flex-wrap gap-4 text-sm">
                            <label class="inline-flex items-center gap-2">
                                <input type="radio" name="status" value="selesai" x-model="status" class="text-angsmart-brand focus:ring-angsmart-brand" />
                                Selesai
                            </label>
                            <label class="inline-flex items-center gap-2">
                                <input type="radio" name="status" value="dalam_proses" x-model="status" class="text-angsmart-brand focus:ring-angsmart-brand" />
                                Dalam Proses
                            </label>
                            <label class="inline-flex items-center gap-2">
                                <input type="radio" name="status" value="belum" x-model="status" class="text-angsmart-brand focus:ring-angsmart-brand" />
                                Belum
                            </label>
                        </div>
                    </div>
                    <div>
                        <label for="notes_{{ $patientSlug }}" class="block text-sm font-medium mb-1">Catatan</label>
                        <textarea id="notes_{{ $patientSlug }}" name="notes" rows="4" x-model="notes" placeholder="Masukkan catatan tindakan keperawatan..." class="w-full rounded-xl border-rs-border text-sm"></textarea>
                    </div>
                    <x-angsmart.button type="submit" variant="primary" class="!w-full">
                        Simpan
                    </x-angsmart.button>
                </form>
            </x-angsmart.glass-panel>

            <x-angsmart.glass-panel>
                <div x-data="angsmartNursingCareActionList(@js($actionsJson), @js($actionListOptions))">
                <h3 class="font-semibold text-rs-text-primary mb-4">Daftar Tindakan</h3>
                <p x-show="actions.length === 0" x-cloak class="text-sm text-rs-text-secondary">Belum ada tindakan tercatat.</p>
                <ul class="space-y-3" x-show="actions.length > 0" x-cloak>
                    <template x-for="action in actions" :key="action.id">
                        <li class="flex items-center justify-between gap-3 rounded-xl border border-rs-border px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                <span x-show="action.status === 'selesai'" x-cloak class="text-rs-success shrink-0" aria-hidden="true">✓</span>
                                <span x-show="action.status === 'belum'" x-cloak class="text-rs-emergency shrink-0" aria-hidden="true">✕</span>
                                <span x-show="action.status === 'dalam_proses'" x-cloak class="text-rs-warning shrink-0" aria-hidden="true">−</span>
                                <span class="text-sm font-medium truncate" x-text="action.name"></span>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <select
                                    class="rounded-xl border-rs-border text-sm py-1.5 pl-2 pr-8 max-w-[9.5rem]"
                                    :value="action.status"
                                    :aria-label="'Ubah status tindakan ' + action.name"
                                    @change="updateStatus(action, $event)"
                                >
                                    <option value="selesai">Selesai</option>
                                    <option value="dalam_proses">Dalam Proses</option>
                                    <option value="belum">Belum</option>
                                </select>
                                <button
                                    type="button"
                                    class="angsmart-table-action-btn angsmart-table-action-btn--danger"
                                    title="Hapus tindakan"
                                    :aria-label="'Hapus tindakan ' + action.name"
                                    @click="remove(action)"
                                >
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </li>
                    </template>
                </ul>
                </div>
            </x-angsmart.glass-panel>
        </div>
    </div>

    <div x-show="activeTab === 'monitoring'" x-cloak>
        <x-angsmart.glass-panel class="overflow-hidden !p-0">
            <div class="px-5 py-4 border-b border-angsmart-glass-border">
                <h3 class="font-semibold text-rs-text-primary">Monitoring Tindakan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="angsmart-table-head text-rs-text-secondary">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Waktu</th>
                            <th class="px-4 py-3 text-left font-semibold">Tindakan</th>
                            <th class="px-4 py-3 text-left font-semibold">Shift</th>
                            <th class="px-4 py-3 text-left font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rs-border/60">
                        @forelse ($monitoringRows as $row)
                            <tr class="hover:bg-white/40">
                                <td class="px-4 py-3">{{ $row['recorded_at'] }}</td>
                                <td class="px-4 py-3">{{ $row['action'] }}</td>
                                <td class="px-4 py-3">{{ ucfirst($row['shift']) }}</td>
                                <td class="px-4 py-3">
                                    <x-angsmart.status-badge :label="$row['status']->label()" :tone="$row['status']->badgeTone()" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-rs-text-secondary">Belum ada tindakan tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-angsmart.glass-panel>
    </div>

    <div x-show="activeTab === 'history'" x-cloak>
        <x-angsmart.glass-panel>
            <h3 class="font-semibold text-rs-text-primary mb-4">Riwayat Asuhan</h3>
            <ul class="space-y-4 text-sm">
                @forelse ($historyRows as $row)
                    <li class="border-l-2 border-angsmart-brand pl-4">
                        <p class="font-semibold">{{ $row['action'] }} — {{ $row['status']->label() }}</p>
                        <p class="text-rs-text-secondary">
                            {{ $row['recorded_at'] }} · Shift {{ ucfirst($row['shift']) }} · {{ $row['nurse_name'] }}
                        </p>
                        @if (! empty($row['notes']))
                            <p class="text-rs-text-secondary mt-1">{{ $row['notes'] }}</p>
                        @endif
                    </li>
                @empty
                    <li class="text-rs-text-secondary">Belum ada riwayat asuhan.</li>
                @endforelse
            </ul>
        </x-angsmart.glass-panel>
    </div>

</div>
