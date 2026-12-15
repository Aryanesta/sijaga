@props([
    'embedUrl' => null,
    'title' => '',
    'thumbnailColor' => 'bg-rs-primary-light',
])

@if (filled($embedUrl))
    <iframe
        {{ $attributes->class(['w-full aspect-video bg-black']) }}
        src="{{ $embedUrl }}"
        title="{{ $title !== '' ? $title : 'Video edukasi YouTube' }}"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen
        referrerpolicy="strict-origin-when-cross-origin"
    ></iframe>
@else
    <div {{ $attributes->class(['aspect-video flex flex-col items-center justify-center text-rs-text-secondary', $thumbnailColor]) }}>
        <svg class="h-16 w-16 text-rs-text-secondary/50 mb-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
        <p class="text-sm font-medium">Pratinjau video (demo)</p>
        <p class="text-xs mt-1">Tambahkan link YouTube untuk menampilkan pemutar.</p>
    </div>
@endif
