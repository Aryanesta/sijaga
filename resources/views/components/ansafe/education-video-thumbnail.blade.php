@props([
    'thumbnailUrl' => null,
    'thumbnailColor' => 'bg-rs-primary-light',
    'duration' => null,
    'imageAlt' => '',
])

<div {{ $attributes->class(['relative overflow-hidden']) }}>
    @if (filled($thumbnailUrl))
        <img
            src="{{ $thumbnailUrl }}"
            alt="{{ $imageAlt }}"
            class="absolute inset-0 h-full w-full object-cover"
            loading="lazy"
            onerror="this.classList.add('hidden'); this.nextElementSibling?.classList.remove('hidden');"
        />
        <div @class(['absolute inset-0 hidden', $thumbnailColor]) aria-hidden="true"></div>
    @else
        <div @class(['absolute inset-0', $thumbnailColor]) aria-hidden="true"></div>
    @endif

    @if (filled($duration))
        <span class="absolute bottom-2 right-2 z-10 rounded-md bg-black/70 px-2 py-0.5 text-xs font-medium text-white tabular-nums">
            {{ $duration }}
        </span>
    @endif

    @if ($slot->isNotEmpty())
        <div class="relative z-10">
            {{ $slot }}
        </div>
    @endif
</div>
