@php
    $services = [
        [
            'index' => '01',
            'title' => 'Surgicare',
            'image' => 'surgicare.jpg',
            'alt' => 'Tim medis di lingkungan operasi bedah',
            'description' => 'Panduan persiapan dan pemulihan operasi untuk Anda dan keluarga, dengan standar keselamatan bedah yang jelas di setiap tahap.',
            'icon' => 'clipboard',
        ],
        [
            'index' => '02',
            'title' => 'Angsmart',
            'image' => 'angsmart.jpg',
            'alt' => 'Perawat mendampingi pasien rawat inap',
            'description' => 'Perawatan di bangsal tercatat rapi setiap hari sehingga tim yang menangani Anda selalu memahami kondisi terbaru.',
            'icon' => 'heart',
        ],
        [
            'index' => '03',
            'title' => 'ANSafe',
            'image' => 'ansafe.jpg',
            'alt' => 'Pasien dalam pemantauan keselamatan dan rehabilitasi',
            'description' => 'Penilaian risiko jatuh saat perawatan dan materi edukasi keselamatan yang mudah diikuti pasien serta pendamping.',
            'icon' => 'shield',
            'colSpan' => 'md:col-span-2 lg:col-span-1',
        ],
    ];
@endphp

<section id="services" class="py-16 sm:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12 sm:mb-16 landing-reveal text-center">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-black tracking-tight">
                Layanan medis kami
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @foreach ($services as $service)
                <article
                    @class([
                        'group landing-reveal landing-service-card relative flex flex-col overflow-hidden rounded-3xl border md:min-h-[320px] bg-white',
                        $service['colSpan'] ?? '',
                    ])
                    tabindex="0"
                >
                    <div class="landing-service-card-media relative shrink-0 aspect-[4/3] md:absolute md:inset-0 md:aspect-auto md:h-full w-full">
                        <img
                            src="{{ asset('images/landing/'.$service['image']) }}"
                            alt="{{ $service['alt'] }}"
                            class="h-full w-full object-cover landing-service-card-img"
                            loading="lazy"
                            decoding="async"
                        >
                        <div
                            class="landing-service-card-scrim absolute inset-0 pointer-events-none"
                            aria-hidden="true"
                        ></div>
                        <h3 class="landing-service-card-title absolute bottom-5 left-6 right-6 z-[1] text-xl sm:text-2xl font-bold text-white drop-shadow-md transition-opacity duration-300 md:group-hover:opacity-0 md:group-focus-within:opacity-0">
                            {{ $service['title'] }}
                        </h3>
                    </div>

                    <div class="landing-service-card-panel relative z-10 flex flex-col flex-1 p-6 sm:p-8 md:absolute md:left-3 md:right-3 md:bottom-3 md:top-auto md:max-h-[min(58%,220px)] md:rounded-2xl md:bg-white md:border md:border-landing-highlight/20 md:shadow-lg md:shadow-landing-highlight/10 md:opacity-0 md:translate-y-8 md:pointer-events-none md:group-hover:opacity-100 md:group-hover:translate-y-0 md:group-hover:pointer-events-auto md:group-focus-within:opacity-100 md:group-focus-within:translate-y-0 md:group-focus-within:pointer-events-auto">
                        <p class="landing-service-index absolute top-4 right-4 sm:top-6 sm:right-6 pointer-events-none select-none" aria-hidden="true">{{ $service['index'] }}</p>
                        <div class="relative z-10 flex flex-col flex-1 min-h-0">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-landing-highlight/10 text-landing-highlight" aria-hidden="true">
                                    @if ($service['icon'] === 'clipboard')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    @elseif ($service['icon'] === 'heart')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    @endif
                                </span>
                                <h3 class="text-lg font-bold text-black">{{ $service['title'] }}</h3>
                            </div>
                            <p class="text-sm text-black/70 leading-relaxed flex-1">
                                {{ $service['description'] }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
