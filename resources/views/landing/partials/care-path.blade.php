@php
    $pathSteps = [
        [
            'index' => '01',
            'title' => 'Daftar & nomor rekam medis',
            'description' => 'Data Anda tercatat sekali dengan nomor rekam medis. Nomor ini dipakai di seluruh layanan rumah sakit.',
            'image' => 'path-registration.jpg',
            'alt' => 'Petugas membantu pasien saat pendaftaran di rumah sakit',
        ],
        [
            'index' => '02',
            'title' => 'Persiapan sebelum operasi',
            'description' => 'Tim medis memastikan Anda siap menjalani operasi. Anda dan keluarga dapat membaca panduan persiapan sebelum hari H.',
            'image' => 'surgicare.jpg',
            'alt' => 'Persiapan dan keselamatan sebelum operasi bedah',
        ],
        [
            'index' => '03',
            'title' => 'Saat dirawat di bangsal',
            'description' => 'Perawat mencatat kondisi dan perawatan setiap hari, lalu meneruskan informasi ke tim yang menggantikan shift.',
            'image' => 'angsmart.jpg',
            'alt' => 'Perawat mendampingi pasien di bangsal rawat inap',
        ],
        [
            'index' => '04',
            'title' => 'Pemulihan setelah operasi',
            'description' => 'Setelah operasi, Anda mendapat petunjuk perawatan dan pemantauan hingga kondisi aman untuk pulang.',
            'image' => 'path-recovery.jpg',
            'alt' => 'Pasien dalam pemulihan pasca operasi',
        ],
        [
            'index' => '05',
            'title' => 'Keselamatan & edukasi',
            'description' => 'Risiko jatuh dinilai saat perawatan; video dan materi keselamatan tersedia untuk Anda dan keluarga.',
            'image' => 'ansafe.jpg',
            'alt' => 'Edukasi keselamatan pasien dan pencegahan risiko jatuh',
        ],
    ];
@endphp

<section id="about" class="py-20 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-3xl mb-12 sm:mb-16 landing-reveal">
            <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold text-black tracking-tight leading-tight">
                Perjalanan layanan terpadu
            </h2>
            <p class="mt-5 text-base sm:text-lg text-black/60 leading-relaxed">
                Dari pendaftaran hingga pulang, kami mendampingi Anda dan keluarga. Informasi perawatan terhubung sehingga Anda tidak perlu mengulang cerita yang sama ke setiap petugas.
            </p>
        </header>

        <div class="lg:grid lg:grid-cols-12 lg:gap-10 xl:gap-14 lg:items-start">
            <div class="hidden lg:block lg:col-span-5 lg:sticky lg:top-28 lg:self-start mb-10 lg:mb-0">
                <div
                    class="landing-path-visual relative aspect-[4/5] w-full overflow-hidden rounded-3xl border border-landing-highlight/15 shadow-lg shadow-landing-highlight/10"
                    data-active-step="0"
                >
                    @foreach ($pathSteps as $stepIndex => $step)
                        <img
                            src="{{ asset('images/landing/'.$step['image']) }}"
                            alt="{{ $step['alt'] }}"
                            class="landing-path-visual-img {{ $stepIndex === 0 ? 'is-active' : '' }}"
                            data-step="{{ $stepIndex }}"
                            loading="lazy"
                            decoding="async"
                        >
                    @endforeach
                    <div class="landing-path-visual-scrim absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="landing-path-track relative pl-10 sm:pl-12">
                    <div class="landing-path-line absolute left-[0.6875rem] sm:left-2 top-2 bottom-2 w-0.5 rounded-full bg-landing-highlight/15" aria-hidden="true">
                        <div class="landing-path-line-fill h-full w-full rounded-full bg-landing-highlight origin-top scale-y-0"></div>
                    </div>

                    <ol class="space-y-6 sm:space-y-8">
                        @foreach ($pathSteps as $stepIndex => $step)
                            <li
                                class="landing-path-step relative"
                                style="--step-index: {{ $stepIndex }}"
                                data-step="{{ $stepIndex }}"
                            >
                                <span
                                    class="landing-path-marker absolute -left-10 sm:-left-12 top-6 flex h-6 w-6 sm:h-7 sm:w-7 items-center justify-center rounded-full border-2 border-landing-highlight/30 bg-white text-[0.65rem] sm:text-xs font-bold text-landing-highlight shadow-sm"
                                    aria-hidden="true"
                                ></span>
                                <article class="rounded-2xl border border-landing-highlight/15 bg-slate-50/80 overflow-hidden shadow-sm shadow-landing-highlight/5">
                                    <div class="lg:hidden relative aspect-[16/10] w-full overflow-hidden">
                                        <img
                                            src="{{ asset('images/landing/'.$step['image']) }}"
                                            alt=""
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                        <div class="landing-path-visual-scrim absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                                    </div>
                                    <div class="p-6 sm:p-7">
                                        <p class="text-sm font-semibold text-landing-highlight tracking-wide mb-2">{{ $step['index'] }}</p>
                                        <h3 class="text-xl sm:text-2xl font-bold text-black tracking-tight">
                                            {{ $step['title'] }}
                                        </h3>
                                        <p class="mt-3 text-sm sm:text-base text-black/65 leading-relaxed">
                                            {{ $step['description'] }}
                                        </p>
                                    </div>
                                </article>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
