@props([
    'progress',
    'ctaKey' => 'journey_cta',
])

<div>
    <p class="mb-6 px-4 text-center text-base font-bold text-rs-text-primary sm:px-6 sm:text-lg">{{ $progress['description'] }}</p>

    <ol
        class="surgicare-readiness-stepper"
        role="list"
        aria-label="Kemajuan edukasi: {{ $progress['percent'] }} persen"
    >
        @foreach ($progress['segments'] as $segment)
            @php
                $status = $segment['status'];
                $isActive = $status === 'active';
                $titleClasses = match ($status) {
                    'active' => 'text-base font-bold text-rs-text-primary',
                    'locked', 'pending' => 'text-base font-medium text-rs-text-primary/50',
                    default => 'text-base font-medium text-rs-text-primary',
                };
            @endphp
            <li
                class="surgicare-readiness-stepper__item"
                aria-label="{{ $segment['label'] }}. {{ $segment['description'] }}"
                @if ($isActive) aria-current="step" @endif
            >
                <div class="surgicare-readiness-stepper__rail">
                    <span
                        class="surgicare-readiness-stepper__marker surgicare-readiness-stepper__marker--{{ $status }}"
                        aria-hidden="true"
                    >
                        @if ($status === 'complete')
                            <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        @elseif ($status === 'active')
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                        @endif
                    </span>
                </div>
                <div class="surgicare-readiness-stepper__content">
                    <p class="{{ $titleClasses }}">{{ $segment['label'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>

    @php
        $journeyCta = $progress[$ctaKey] ?? null;
    @endphp

    @if ($journeyCta['visible'] ?? false)
        <div class="mt-8 flex justify-center">
            <x-surgicare.patient.primary-cta-link
                :href="route($journeyCta['route'])"
                :label="$journeyCta['label']"
            />
        </div>
    @endif
</div>
