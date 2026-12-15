<x-ansafe-layout pageTitle="Pusat Edukasi">
    <div
        x-data="ansafeEducationGallery(@js($videos), @js($categories), @js($formInitial), @js($openCreateModal))"
        class="space-y-6"
    >
        <x-ansafe.unsaved-leave-modal />

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between animate-element animate-delay-100">
            <div class="flex gap-2 w-full sm:max-w-md sm:flex-1">
                <label class="relative flex-1 min-w-0">
                    <span class="sr-only">Cari judul video</span>
                    <x-icons.magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-rs-text-secondary" />
                    <input
                        type="search"
                        x-model="search"
                        placeholder="Cari judul video..."
                        class="ansafe-filter-input w-full py-2.5 pl-10 pr-4"
                    />
                </label>
                <select
                    :value="categoryFilter"
                    @change="setCategoryFilter($event.target.value)"
                    class="xl:hidden ansafe-filter-input py-2.5 shrink-0 w-auto min-w-[7.5rem] max-w-[10rem]"
                    aria-label="Filter kategori"
                >
                    <option value="semua">Semua Video</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <button
                type="button"
                @click="openCreateModal()"
                class="ansafe-btn-primary inline-flex shrink-0 items-center justify-center rounded-xl px-5 py-2.5 text-sm font-semibold"
            >
                Tambah Video YouTube
            </button>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            <div class="xl:col-span-9 space-y-4 animate-element animate-delay-200">
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 transition-[opacity,transform] duration-200 ease-out"
                    :class="listTransitioning ? 'opacity-0 translate-y-1' : 'opacity-100 translate-y-0'"
                    aria-live="polite"
                    :aria-busy="listTransitioning"
                >
                    <template x-for="video in filteredVideos()" :key="video.id">
                        <a
                            :href="`{{ url('/apps/ansafe/education') }}/${video.id}`"
                            class="ansafe-glass-card ansafe-surface overflow-hidden rounded-xl flex flex-col hover:border-slate-300 transition-colors"
                        >
                            <div class="relative h-36 overflow-hidden">
                                <div class="absolute inset-0" :class="video.thumbnail_color" aria-hidden="true"></div>
                                <img
                                    x-show="video.thumbnail_url"
                                    x-cloak
                                    :src="video.thumbnail_url"
                                    :alt="video.title"
                                    class="absolute inset-0 h-full w-full object-cover"
                                    loading="lazy"
                                />
                                <span class="absolute bottom-2 right-2 z-10 rounded-md bg-black/70 px-2 py-0.5 text-xs text-white font-medium" x-text="video.duration"></span>
                                <span
                                    class="absolute top-2 left-2 z-10 rounded-full px-2 py-0.5 text-xs font-semibold"
                                    :class="video.is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                    x-text="video.is_published ? 'Terbit' : 'Nonaktif'"
                                ></span>
                            </div>
                            <div class="relative z-10 p-4 flex-1">
                                <h3 class="font-semibold text-rs-text-primary text-sm leading-snug" x-text="video.title"></h3>
                                <p class="text-xs text-rs-text-secondary mt-1" x-text="categoryName(video.category_id)"></p>
                            </div>
                        </a>
                    </template>
                </div>
                <p
                    x-show="filteredVideos().length === 0 && !listTransitioning"
                    x-cloak
                    class="text-sm text-rs-text-secondary transition-opacity duration-200"
                >Tidak ada video untuk filter ini.</p>
            </div>

            <aside class="hidden xl:block xl:col-span-3 animate-element animate-delay-300">
                <x-ansafe.glass-panel title="Kategori Video" class="xl:sticky xl:top-24">
                    <div class="space-y-1">
                        <button
                            type="button"
                            @click="setCategoryFilter('semua')"
                            :class="categoryFilter === 'semua' ? 'bg-gradient-to-r from-ansafe-stat-patient-from to-ansafe-stat-patient-to text-ansafe-stat-patient-text font-semibold shadow-sm' : 'text-rs-text-secondary hover:bg-white/60'"
                            class="w-full text-left rounded-xl px-3 py-2 text-sm transition-colors"
                        >Semua Video</button>
                        <template x-for="category in categories" :key="category.id">
                            <button
                                type="button"
                                @click="setCategoryFilter(category.id)"
                                :class="categoryFilter === category.id ? 'bg-gradient-to-r from-ansafe-stat-patient-from to-ansafe-stat-patient-to text-ansafe-stat-patient-text font-semibold shadow-sm' : 'text-rs-text-secondary hover:bg-white/60'"
                                class="w-full text-left rounded-xl px-3 py-2 text-sm transition-colors"
                                x-text="category.name"
                            ></button>
                        </template>
                    </div>
                </x-ansafe.glass-panel>
            </aside>
        </div>

        @include('apps.ansafe.education.partials.create-video-modal', ['categories' => $categories])
    </div>
</x-ansafe-layout>
