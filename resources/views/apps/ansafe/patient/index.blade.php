@php
    $categoryMap = collect($categories)->pluck('name', 'id')->all();
@endphp

<x-ansafe-patient-layout>
    <div
        class="mx-auto w-full max-w-2xl space-y-6"
        x-data="ansafePatientPortal(@js($videos), @js($understoodVideoIds), @js($categoryMap), @js($categories))"
        @keydown.escape.window="drawerOpen && closeDrawer()"
    >
        <x-ansafe.patient.account-card :patient="$patient" />

        <x-ansafe.patient.portal-nav active="video" />

        <section class="ansafe-patient-card p-5">
            <h2 class="text-sm font-semibold text-rs-text-primary mb-4">Video</h2>

            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <label class="relative block min-w-0 flex-1 sm:max-w-md">
                    <span class="sr-only">Cari video</span>
                    <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
                    <input
                        type="search"
                        x-model.debounce.200ms="searchQuery"
                        aria-label="Cari video"
                        placeholder="Cari judul atau kategori"
                        class="w-full rounded-xl border border-rs-border/60 bg-white py-2 pl-10 pr-3 text-sm text-rs-text-primary shadow-sm placeholder:text-rs-text-secondary focus:border-ansafe-brand-mid focus:outline-none focus:ring-2 focus:ring-ansafe-brand-mid/30"
                    />
                </label>
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori">
                    <button
                        type="button"
                        @click="setCategoryFilter('all')"
                        class="rounded-full px-3 py-1 text-xs font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-ansafe-brand-mid/40"
                        :class="categoryFilter === 'all'
                            ? 'bg-ansafe-brand text-white'
                            : 'border border-rs-border/60 bg-white text-rs-text-secondary hover:border-ansafe-brand-mid/40'"
                    >
                        Semua
                    </button>
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            @click="setCategoryFilter(@js($cat['id']))"
                            class="rounded-full px-3 py-1 text-xs font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-ansafe-brand-mid/40"
                            :class="categoryFilter === @js($cat['id'])
                                ? 'bg-ansafe-brand text-white'
                                : 'border border-rs-border/60 bg-white text-rs-text-secondary hover:border-ansafe-brand-mid/40'"
                        >
                            {{ $cat['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <p
                x-show="filteredVideos().length === 0 && !listTransitioning"
                x-cloak
                class="text-sm text-rs-text-secondary py-6 text-center transition-opacity duration-200"
            >
                Tidak ada video yang cocok dengan pencarian atau filter.
            </p>

            <div
                class="grid grid-cols-1 sm:grid-cols-2 gap-4 transition-[opacity,transform] duration-200 ease-out"
                :class="listTransitioning ? 'opacity-0 translate-y-1' : 'opacity-100 translate-y-0'"
                aria-live="polite"
                :aria-busy="listTransitioning"
            >
                <template x-for="video in filteredVideos()" :key="video.id">
                    <button
                        type="button"
                        @click="openDrawer(video)"
                        class="ansafe-patient-card flex flex-col overflow-hidden text-left transition-shadow hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-ansafe-brand-mid focus-visible:ring-offset-2"
                    >
                        <div class="relative h-32 sm:h-36 overflow-hidden">
                            <div class="absolute inset-0" :class="video.thumbnail_color" aria-hidden="true"></div>
                            <img
                                x-show="video.thumbnail_url"
                                x-cloak
                                :src="video.thumbnail_url"
                                :alt="video.title"
                                class="absolute inset-0 h-full w-full object-cover"
                                loading="lazy"
                            />
                            <span
                                class="absolute bottom-2 right-2 z-10 rounded-md bg-black/70 px-2 py-0.5 text-xs font-medium text-white tabular-nums"
                                x-text="video.duration"
                            ></span>
                            <span
                                x-show="isUnderstood(video.id)"
                                x-cloak
                                class="absolute top-2 left-2 z-10 inline-flex items-center gap-1 rounded-md bg-emerald-600/90 px-2 py-0.5 text-xs font-semibold text-white"
                            >
                                ✓ Dipahami
                            </span>
                        </div>
                        <div class="p-4 flex-1">
                            <h3 class="font-semibold text-rs-text-primary text-sm leading-snug line-clamp-2" x-text="video.title"></h3>
                            <p class="mt-1 text-xs text-rs-text-secondary" x-text="categoryLabel(video.category_id)"></p>
                        </div>
                    </button>
                </template>
            </div>
        </section>

        <div
            x-show="drawerOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            :aria-label="activeVideo ? activeVideo.title : 'Video edukasi'"
        >
            <button
                type="button"
                class="absolute inset-0 bg-black/40"
                @click="closeDrawer()"
                aria-label="Tutup"
            ></button>

            <div
                x-show="drawerOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click.stop
                class="relative z-10 w-full max-w-lg max-h-[min(90vh,36rem)] overflow-y-auto ansafe-patient-card shadow-xl"
            >
                <div class="p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-3 border-b border-rs-border/60 pb-3 mb-4">
                        <p class="text-sm font-semibold text-rs-text-primary truncate pr-2" x-text="activeVideo?.title"></p>
                        <button
                            type="button"
                            class="rounded-lg p-2 text-rs-text-secondary hover:bg-rs-border/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-ansafe-brand-mid"
                            @click="closeDrawer()"
                            aria-label="Tutup panel"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <template x-if="activeVideo">
                        <div>
                            <template x-if="activeVideo.embed_url">
                                <iframe
                                    class="w-full aspect-video rounded-xl bg-black"
                                    :key="activeVideo.id"
                                    :src="activeVideo.embed_url"
                                    :title="activeVideo.title"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                    referrerpolicy="strict-origin-when-cross-origin"
                                ></iframe>
                            </template>
                            <template x-if="!activeVideo.embed_url">
                                <div
                                    class="aspect-video flex items-center justify-center rounded-xl text-sm text-rs-text-secondary"
                                    :class="activeVideo.thumbnail_color"
                                >
                                    Pratinjau video (demo)
                                </div>
                            </template>

                            <form
                                method="POST"
                                action="{{ route('apps.ansafe.patient.engagement.store') }}"
                                class="mt-4 space-y-3"
                            >
                                @csrf
                                <input type="hidden" name="video_id" :value="activeVideo.id">

                                <button
                                    type="submit"
                                    class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold ansafe-btn-primary disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:transform-none"
                                    :disabled="isUnderstood(activeVideo.id)"
                                >
                                    <span x-text="isUnderstood(activeVideo.id) ? 'Sudah dicatat' : 'Sudah dipahami'"></span>
                                </button>
                            </form>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-ansafe-patient-layout>
