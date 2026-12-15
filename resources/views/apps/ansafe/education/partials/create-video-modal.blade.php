<template x-teleport="body">
    <div
        x-show="createModalOpen"
        x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="ansafe-education-create-title"
    >
        <button
            type="button"
            class="absolute inset-0 bg-black/40"
            @click="closeCreateModal()"
            aria-label="Tutup"
        ></button>

        <div
            class="relative flex max-h-[min(90vh,40rem)] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-rs-border bg-rs-surface shadow-xl"
            @click.stop
        >
            <div class="flex items-center justify-between border-b border-rs-border px-5 py-4 shrink-0">
                <h2 id="ansafe-education-create-title" class="text-lg font-bold text-rs-text-primary">Tambah Video YouTube</h2>
                <button
                    type="button"
                    class="rounded-lg p-2 text-rs-text-secondary hover:bg-rs-background"
                    @click="closeCreateModal()"
                    aria-label="Tutup"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form
                x-ref="createVideoForm"
                method="POST"
                action="{{ route('apps.ansafe.education.store') }}"
                enctype="multipart/form-data"
                data-ansafe-unsaved-form
                class="flex flex-1 flex-col min-h-0"
            >
                @csrf

                <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">
                    <div>
                        <label for="education_create_youtube_url" class="block text-sm font-medium text-rs-text-primary mb-1">Link video YouTube</label>
                        <input
                            id="education_create_youtube_url"
                            type="url"
                            name="youtube_url"
                            x-model="youtube_url"
                            required
                            placeholder="https://www.youtube.com/watch?v=..."
                            @class([
                                'ansafe-filter-input w-full py-2.5',
                                'ring-2 ring-rs-emergency/40' => $errors->has('youtube_url'),
                            ])
                            @if ($errors->has('youtube_url')) aria-invalid="true" @endif
                        />
                        @error('youtube_url')
                            <p class="mt-1 text-xs text-rs-emergency">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="education_create_thumbnail" class="block text-sm font-medium text-rs-text-primary mb-1">Thumbnail (opsional)</label>
                        <p class="text-xs text-rs-text-secondary mb-2">Kosongkan untuk memakai thumbnail YouTube otomatis.</p>
                        <input
                            id="education_create_thumbnail"
                            type="file"
                            name="thumbnail"
                            accept="image/jpeg,image/png,image/webp"
                            @class([
                                'w-full text-sm text-rs-text-secondary file:mr-4 file:rounded-lg file:border-0 file:bg-ansafe-stat-patient-from file:px-3 file:py-2 file:text-sm file:font-semibold file:text-ansafe-stat-patient-text',
                                'ring-2 ring-rs-emergency/40 rounded-lg' => $errors->has('thumbnail'),
                            ])
                            @if ($errors->has('thumbnail')) aria-invalid="true" @endif
                        />
                        @error('thumbnail')
                            <p class="mt-1 text-xs text-rs-emergency">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="education_create_title" class="block text-sm font-medium text-rs-text-primary mb-1">Judul</label>
                        <input
                            id="education_create_title"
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
                        @error('title')
                            <p class="mt-1 text-xs text-rs-emergency">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="education_create_description" class="block text-sm font-medium text-rs-text-primary mb-1">Deskripsi</label>
                        <textarea
                            id="education_create_description"
                            name="description"
                            rows="4"
                            x-model="description"
                            @class([
                                'ansafe-filter-input w-full py-2.5',
                                'ring-2 ring-rs-emergency/40' => $errors->has('description'),
                            ])
                            @if ($errors->has('description')) aria-invalid="true" @endif
                        ></textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-rs-emergency">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="education_create_category_id" class="block text-sm font-medium text-rs-text-primary mb-1">Kategori</label>
                        <select
                            id="education_create_category_id"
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
                        @error('category_id')
                            <p class="mt-1 text-xs text-rs-emergency">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="shrink-0 flex flex-wrap justify-end gap-3 border-t border-rs-border px-5 py-3">
                    <x-ansafe.button type="button" variant="outline" class="!w-auto shrink-0" @click="closeCreateModal()">
                        Batal
                    </x-ansafe.button>
                    <x-ansafe.button type="submit" variant="primary" class="!w-auto shrink-0">
                        Simpan &amp; Lanjutkan
                    </x-ansafe.button>
                </div>
            </form>
        </div>
    </div>
</template>
