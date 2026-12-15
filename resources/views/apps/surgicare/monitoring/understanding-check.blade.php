@php
    use App\Support\Surgicare\Patient\UnderstandingCheckPhase;

    $patient = $detail['patient'];
    $phaseKey = ($detail['quiz_tab'] ?? 'pre') === 'post'
        ? UnderstandingCheckPhase::PostOperative->value
        : UnderstandingCheckPhase::PreOperative->value;
    $phase = $detail['phases'][$phaseKey];
@endphp

<x-surgicare-layout :pageTitle="$detail['page_title']">
    <x-surgicare.monitoring.patient-header
        :patient="$patient"
        :segments="$detail['journey_segments']"
        :current-step-key="$detail['journey_current_step_key']"
    />

    <div class="space-y-8">
            <section class="bg-rs-surface border border-rs-border rounded-2xl shadow-sm overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-rs-border px-5 py-4">
                    <h3 class="font-semibold text-rs-text-primary">{{ $phase['label'] }}</h3>
                    @if ($phase['completed'])
                        <div class="flex flex-wrap items-center gap-3 text-sm">
                            @if ($phase['score_label'])
                                <x-surgicare.status-badge :label="'Skor '.$phase['score_label']" tone="surgicare" />
                            @endif
                            @if ($phase['submitted_at'])
                                <span class="text-rs-text-secondary">{{ $phase['submitted_at'] }}</span>
                            @endif
                        </div>
                    @else
                        <x-surgicare.status-badge label="Belum dikerjakan" tone="warning" />
                    @endif
                </div>

                @if ($phase['completed'] && $phase['answers'] !== [])
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-rs-background text-rs-text-secondary">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold">Pertanyaan</th>
                                    <th class="px-4 py-3 text-left font-semibold">Jawaban pasien</th>
                                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-rs-border">
                                @foreach ($phase['answers'] as $answer)
                                    <tr>
                                        <td class="px-4 py-3 align-top text-rs-text-primary">{{ $answer['prompt'] }}</td>
                                        <td class="px-4 py-3 align-top">
                                            <p>{{ $answer['given_answer'] }}</p>
                                            @if ($answer['correct_answer'])
                                                <p class="mt-1 text-xs text-rs-text-secondary">
                                                    Jawaban benar: <span class="font-medium text-rs-text-primary">{{ $answer['correct_answer'] }}</span>
                                                </p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 align-top">
                                            <x-surgicare.status-badge
                                                :label="$answer['is_correct'] ? 'Benar' : 'Salah'"
                                                :tone="$answer['is_correct'] ? 'success' : 'emergency'"
                                            />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif ($phase['completed'])
                    <p class="px-5 py-6 text-sm text-rs-text-secondary">Tidak ada jawaban tercatat untuk attempt ini.</p>
                @else
                    <p class="px-5 py-6 text-sm text-rs-text-secondary">Pasien belum menyelesaikan quiz pada fase ini.</p>
                @endif
            </section>
    </div>
</x-surgicare-layout>
