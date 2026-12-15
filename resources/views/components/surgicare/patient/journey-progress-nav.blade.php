@props([
    'segments',
    'currentStepKey' => null,
    'variant' => 'patient',
])

<nav
    class="surgicare-journey-progress-nav"
    aria-label="Langkah edukasi pasien"
>
    <ol class="surgicare-journey-progress-nav__list" role="list">
        @foreach ($segments as $segment)
            @php
                $status = $segment['status'];
                $isCurrent = ($currentStepKey ?? '') === ($segment['key'] ?? '');
                $isComplete = $segment['complete'] ?? false;
                $shortLabel = $segment['short_label'] ?? $segment['label'];
                $isMonitoring = $variant === 'monitoring';
                $canLink = $isMonitoring
                    || $status === 'complete'
                    || $isComplete
                    || $status === 'active'
                    || ($isCurrent && $status !== 'locked');
                $href = null;
                if ($canLink) {
                    $routeParameters = $segment['route_parameters'] ?? [];
                    $href = route($segment['route'], $routeParameters);
                }
                $itemClasses = [
                    'surgicare-journey-progress-nav__item',
                    'surgicare-journey-progress-nav__item--'.$status,
                ];
                if ($isComplete) {
                    $itemClasses[] = 'surgicare-journey-progress-nav__item--connector-filled';
                }
            @endphp
            <li
                @class($itemClasses)
                @if ($isCurrent) aria-current="step" @endif
            >
                @if ($href !== null)
                    <a
                        href="{{ $href }}"
                        @class([
                            'surgicare-journey-progress-nav__step surgicare-journey-progress-nav__step--link w-full',
                            'surgicare-journey-progress-nav__step--complete' => $status === 'complete',
                        ])
                        title="{{ $segment['label'] }}"
                    >
                        <span class="surgicare-journey-progress-nav__marker" aria-hidden="true">
                            @if ($status === 'complete')
                                <svg class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            @else
                                <span class="surgicare-journey-progress-nav__marker-dot"></span>
                            @endif
                        </span>
                        <span class="surgicare-journey-progress-nav__label">{{ $shortLabel }}</span>
                    </a>
                @else
                    <span
                        class="surgicare-journey-progress-nav__step"
                        @if ($status === 'locked') title="Selesaikan langkah sebelumnya terlebih dahulu." @endif
                        aria-disabled="true"
                    >
                        <span class="surgicare-journey-progress-nav__marker" aria-hidden="true">
                            <span class="surgicare-journey-progress-nav__marker-dot"></span>
                        </span>
                        <span class="surgicare-journey-progress-nav__label">{{ $shortLabel }}</span>
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
