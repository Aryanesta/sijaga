@php
    use App\Support\Ansafe\YoutubeEmbedUrl;

    $categoryName = collect($categories)->firstWhere('id', $video['category_id'])['name'] ?? $video['category_id'];
    $defaultYoutubeUrl = YoutubeEmbedUrl::toWatchUrl($video['embed_url'] ?? '');
    $formInitial = [
        'title' => old('title', $video['title']),
        'description' => old('description', $video['description'] ?? ''),
        'category_id' => old('category_id', $video['category_id']),
        'youtube_url' => old('youtube_url', $defaultYoutubeUrl),
    ];
    $isPublished = (bool) ($video['is_published'] ?? true);
@endphp

<x-ansafe-layout pageTitle="Detail Video">
    <div
        class="max-w-4xl mx-auto space-y-6"
        x-data="ansafeEducationFormGuard(@js($formInitial))"
    >
        <x-ansafe.unsaved-leave-modal />

        <div class="flex items-start gap-3">
            <a
                href="{{ route('apps.ansafe.education.index') }}"
                class="shrink-0 mt-1.5 rounded-xl p-2 text-ansafe-brand hover:bg-orange-50/80 transition-colors"
                aria-label="Kembali ke galeri"
            >
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div class="flex-1 min-w-0 flex flex-wrap items-center gap-2">
                <x-ansafe.page-header
                    class="!mb-0 flex-1 min-w-0"
                    :title="$video['title']"
                />
                <span @class([
                    'rounded-full px-2.5 py-0.5 text-xs font-semibold shrink-0',
                    'bg-emerald-100 text-emerald-800' => $isPublished,
                    'bg-amber-100 text-amber-800' => ! $isPublished,
                ])>
                    {{ $isPublished ? 'Terbit' : 'Nonaktif' }}
                </span>
            </div>
        </div>

        <div class="ansafe-glass-card ansafe-surface overflow-hidden rounded-xl shadow-sm">
            <x-ansafe.youtube-embed
                :embed-url="$video['embed_url'] ?? null"
                :title="$video['title']"
                :thumbnail-color="$video['thumbnail_color']"
            />
        </div>

        <form
            method="POST"
            action="{{ route('apps.ansafe.education.update', $video['id']) }}"
            enctype="multipart/form-data"
            data-ansafe-unsaved-form
            class="ansafe-glass-card ansafe-surface rounded-xl p-6 shadow-sm space-y-4"
        >
            @csrf
            @method('PATCH')

            <h2 class="relative z-10 text-lg font-bold text-ansafe-brand-dark">Edit informasi video</h2>

            <div class="relative z-10">
                <label for="youtube_url" class="block text-sm font-medium text-rs-text-primary mb-1">Link video YouTube</label>
                <input
                    id="youtube_url"
                    type="url"
                    name="youtube_url"
                    x-model="youtube_url"
                    required
                    @class([
                        'ansafe-filter-input w-full py-2.5',
                        'ring-2 ring-rs-emergency/40' => $errors->has('youtube_url'),
                    ])
                    @if ($errors->has('youtube_url')) aria-invalid="true" @endif
                />
            </div>

            @if (! empty($video['thumbnail_url']))
                <div class="relative z-10">
                    <p class="text-sm font-medium text-rs-text-primary mb-2">Thumbnail saat ini</p>
                    <img
                        src="{{ $video['thumbnail_url'] }}"
                        alt=""
                        class="h-24 w-full max-w-xs rounded-xl object-cover border border-rs-border/60"
                    />
                </div>
            @endif

            <div class="relative z-10">
                <label for="thumbnail" class="block text-sm font-medium text-rs-text-primary mb-1">Ganti thumbnail (opsional)</label>
                <p class="text-xs text-rs-text-secondary mb-2">Kosongkan untuk tetap memakai thumbnail YouTube otomatis.</p>
                <input
                    id="thumbnail"
                    type="file"
                    name="thumbnail"
                    accept="image/jpeg,image/png,image/webp"
                    @class([
                        'w-full text-sm text-rs-text-secondary file:mr-4 file:rounded-lg file:border-0 file:bg-ansafe-stat-patient-from file:px-3 file:py-2 file:text-sm file:font-semibold file:text-ansafe-stat-patient-text',
                        'ring-2 ring-rs-emergency/40 rounded-lg' => $errors->has('thumbnail'),
                    ])
                    @if ($errors->has('thumbnail')) aria-invalid="true" @endif
                />
            </div>

            <div class="relative z-10">
                <label class="inline-flex items-center gap-2 text-sm text-rs-text-primary">
                    <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-rs-border text-ansafe-brand focus:ring-ansafe-brand-mid/40">
                    Hapus thumbnail kustom (kembali ke YouTube)
                </label>
            </div>

            <div class="relative z-10">
                <label for="title" class="block text-sm font-medium text-rs-text-primary mb-1">Judul</label>
                <input
                    id="title"
                    type="text"
                    name="title"
                    x-model="title"
                    required
                    @class([
                        'ansafe-filter-input w-full py-2.5',
                        'ring-2 ring-rs-emergency/40' => $errors->has('title'),
                    ])
                    @if ($errors->has('title')) aria-invalid="true" @endif
                />
            </div>

            <div class="relative z-10">
                <label for="description" class="block text-sm font-medium text-rs-text-primary mb-1">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    x-model="description"
                    @class([
                        'ansafe-filter-input w-full py-2.5',
                        'ring-2 ring-rs-emergency/40' => $errors->has('description'),
                    ])
                    @if ($errors->has('description')) aria-invalid="true" @endif
                ></textarea>
            </div>

            <div class="relative z-10">
                <label for="category_id" class="block text-sm font-medium text-rs-text-primary mb-1">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    x-model="category_id"
                    required
                    @class([
                        'ansafe-filter-input w-full py-2.5',
                        'ring-2 ring-rs-emergency/40' => $errors->has('category_id'),
                    ])
                    @if ($errors->has('category_id')) aria-invalid="true" @endif
                >
                    @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <p class="relative z-10 text-xs text-rs-text-secondary">Kategori saat ini: {{ $categoryName }}</p>

            <div class="relative z-10 flex flex-wrap gap-3 justify-end pt-2">
                <x-ansafe.button type="submit" variant="primary" class="!w-auto">
                    Simpan perubahan
                </x-ansafe.button>
            </div>
        </form>

        <div
            class="ansafe-glass-card ansafe-surface rounded-xl p-6 shadow-sm space-y-4"
            x-data="ansafeEducationVideoActions()"
        >
            <h2 class="relative z-10 text-lg font-bold text-ansafe-brand-dark">Kelola video</h2>
            <p class="relative z-10 text-sm text-rs-text-secondary">
                Nonaktifkan video agar tidak tampil di portal pasien. Hapus permanen hanya jika video tidak diperlukan lagi.
            </p>

            <div class="relative z-10 flex flex-wrap gap-3">
                @if ($isPublished)
                    <form
                        x-ref="unpublishForm"
                        method="POST"
                        action="{{ route('apps.ansafe.education.unpublish', $video['id']) }}"
                        class="inline"
                    >
                        @csrf
                        @method('PATCH')
                        <x-ansafe.button
                            type="button"
                            variant="outline"
                            class="!w-auto"
                            @click.prevent="confirmAndSubmit($refs.unpublishForm, {
                                title: 'Nonaktifkan video?',
                                text: 'Video tidak akan tampil di portal pasien sampai diaktifkan kembali.',
                                confirmText: 'Ya, nonaktifkan',
                            })"
                        >
                            Nonaktifkan video
                        </x-ansafe.button>
                    </form>
                @else
                    <form
                        x-ref="publishForm"
                        method="POST"
                        action="{{ route('apps.ansafe.education.publish', $video['id']) }}"
                        class="inline"
                    >
                        @csrf
                        @method('PATCH')
                        <x-ansafe.button
                            type="button"
                            variant="primary"
                            class="!w-auto"
                            @click.prevent="confirmAndSubmit($refs.publishForm, {
                                title: 'Aktifkan video kembali?',
                                text: 'Video akan tampil lagi di portal pasien sesuai kategorinya.',
                                confirmText: 'Ya, aktifkan',
                            })"
                        >
                            Aktifkan kembali
                        </x-ansafe.button>
                    </form>
                @endif

                <form
                    x-ref="destroyForm"
                    method="POST"
                    action="{{ route('apps.ansafe.education.destroy', $video['id']) }}"
                    class="inline"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="button"
                        class="ansafe-btn-outline block !w-auto rounded-xl border border-rs-emergency/40 px-4 py-3 text-sm font-semibold text-rs-emergency hover:bg-rs-emergency/5"
                        @click.prevent="confirmAndSubmit($refs.destroyForm, {
                            title: 'Hapus video permanen?',
                            text: 'Video dan riwayat «Sudah dipahami» pasien ikut terhapus. Tindakan ini tidak bisa dibatalkan.',
                            confirmText: 'Ya, hapus permanen',
                        })"
                    >
                        Hapus permanen
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-ansafe.glass-panel title="Sudah menonton">
                @if ($watchEvents === [])
                    <p class="text-sm text-rs-text-secondary">Belum ada data penonton.</p>
                @else
                    <ul class="space-y-2">
                        @foreach ($watchEvents as $event)
                            <li class="rounded-xl border border-orange-100/80 px-3 py-2 text-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-medium text-rs-text-primary">{{ $event['patient_name'] }}</span>
                                    <span @class([
                                        'rounded-full px-2 py-0.5 text-xs font-semibold',
                                        'bg-rs-primary-light/50 text-rs-primary-dark' => $event['viewed_by'] === 'pasien',
                                        'bg-orange-100 text-orange-800' => $event['viewed_by'] === 'keluarga',
                                    ])>
                                        {{ $event['viewed_by'] === 'pasien' ? 'Pasien' : 'Keluarga' }}
                                    </span>
                                </div>
                                <p class="text-xs text-rs-text-secondary mt-1">{{ $event['viewed_at'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-ansafe.glass-panel>

            <x-ansafe.glass-panel title="Belum menonton">
                @if ($notWatchedPatients === [])
                    <p class="text-sm text-rs-text-secondary">Semua pasien demo telah menonton.</p>
                @else
                    <ul class="space-y-1 text-sm text-rs-text-secondary">
                        @foreach ($notWatchedPatients as $patient)
                            <li class="bg-white/60 rounded-lg px-3 py-1.5">{{ $patient['name'] }}</li>
                        @endforeach
                    </ul>
                @endif
            </x-ansafe.glass-panel>
        </div>
    </div>
</x-ansafe-layout>
