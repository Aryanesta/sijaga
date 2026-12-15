@php
    $facilitySlides = [
        [
            'image' => 'hero.jpg',
            'alt' => 'Ruang pelayanan kesehatan yang nyaman untuk pasien dan keluarga',
        ],
        [
            'image' => 'path-registration.jpg',
            'alt' => 'Loket pendaftaran pasien di rumah sakit',
        ],
        [
            'image' => 'surgicare.jpg',
            'alt' => 'Fasilitas operasi dan tim bedah',
        ],
        [
            'image' => 'angsmart.jpg',
            'alt' => 'Bangsal rawat inap dengan perawat mendampingi pasien',
        ],
        [
            'image' => 'path-recovery.jpg',
            'alt' => 'Area pemulihan pasien setelah tindakan medis',
        ],
        [
            'image' => 'ansafe.jpg',
            'alt' => 'Program keselamatan dan edukasi kesehatan pasien',
        ],
    ];
    $facilitySlideCount = count($facilitySlides);
@endphp

<section id="patient-care" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 landing-reveal">
        <div class="landing-facility-panel rounded-3xl p-6 sm:p-10 shadow-lg shadow-landing-highlight/25">
            <h2 class="text-2xl sm:text-3xl font-bold text-white mb-8">Galeri</h2>

            <div
                class="landing-facility-carousel relative aspect-[16/10] max-h-[420px] w-full rounded-2xl overflow-hidden bg-slate-900/20 ring-1 ring-white/10"
                x-data="facilityCarousel({{ $facilitySlideCount }})"
                x-init="init()"
                role="region"
                aria-roledescription="carousel"
                aria-label="Galeri fasilitas"
            >
                    @foreach ($facilitySlides as $index => $slide)
                        <div
                            class="landing-facility-slide absolute inset-0"
                            :class="{ 'is-active': active === {{ $index }} }"
                            x-bind:aria-hidden="active !== {{ $index }}"
                        >
                            <img
                                src="{{ asset('images/landing/'.$slide['image']) }}"
                                alt="{{ $slide['alt'] }}"
                                class="h-full w-full object-cover pointer-events-none"
                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                decoding="async"
                            >
                        </div>
                    @endforeach

                    <button
                        type="button"
                        class="landing-facility-hitzone landing-facility-hitzone-prev"
                        @click="prev()"
                        aria-label="Foto fasilitas sebelumnya"
                    ></button>
                    <button
                        type="button"
                        class="landing-facility-hitzone landing-facility-hitzone-next"
                        @click="next()"
                        aria-label="Foto fasilitas berikutnya"
                    ></button>

                <div class="landing-facility-bottom absolute inset-x-0 bottom-0 z-30 pointer-events-none">
                    <div class="landing-facility-dash-row flex justify-center gap-3 px-4 pb-3 sm:pb-4" role="tablist" aria-label="Pilih foto fasilitas">
                        @foreach ($facilitySlides as $index => $slide)
                            <button
                                type="button"
                                class="landing-facility-dash pointer-events-auto"
                                :class="{ 'is-active': active === {{ $index }} }"
                                @click="goTo({{ $index }})"
                                role="tab"
                                aria-label="Foto {{ $index + 1 }} dari {{ $facilitySlideCount }}"
                                :aria-selected="active === {{ $index }} ? 'true' : 'false'"
                            >
                                <span class="landing-facility-dash-track" aria-hidden="true">
                                    <span
                                        class="landing-facility-dash-fill"
                                        :class="{ 'is-running': autoplayEnabled && active === {{ $index }} }"
                                        :style="active === {{ $index }} ? `--dash-duration: ${intervalMs}ms` : null"
                                        :key="progressEpoch"
                                    ></span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
