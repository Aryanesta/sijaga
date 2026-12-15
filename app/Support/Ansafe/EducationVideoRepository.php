<?php

namespace App\Support\Ansafe;

use App\Enums\Ansafe\EducationVideoCategory;
use App\Models\EducationVideo;
use App\Support\Cache\MasterContentCache;
use Illuminate\Support\Facades\Storage;

final class EducationVideoRepository
{
    private const CACHE_ASPECT_PUBLISHED_IDS = 'ansafe:education:published_video_ids';

    /**
     * @return list<EducationVideo>
     */
    public function publishedVideos(): array
    {
        /** @var list<int> $ids */
        $ids = MasterContentCache::flexible(
            self::CACHE_ASPECT_PUBLISHED_IDS,
            MasterContentCache::defaultTtl(),
            fn (): array => $this->publishedVideoIds(),
        );

        if ($ids === []) {
            return [];
        }

        return EducationVideo::query()
            ->whereIn('id', $ids)
            ->orderBy('title')
            ->get()
            ->all();
    }

    /**
     * @return list<int>
     */
    private function publishedVideoIds(): array
    {
        return EducationVideo::query()
            ->where('is_published', true)
            ->orderBy('title')
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id)
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function toFrontend(EducationVideo $video): array
    {
        return [
            'id' => $video->slug,
            'title' => $video->title,
            'description' => $video->description ?? '',
            'category_id' => $video->category->frontendId(),
            'duration' => sprintf('%02d:%02d', intdiv($video->duration_seconds, 60), $video->duration_seconds % 60),
            'tags' => [],
            'thumbnail_color' => 'bg-rs-primary-light',
            'watch_events' => [],
            'embed_url' => $video->embed_url,
            'thumbnail_url' => $video->displayThumbnailUrl(),
            'is_published' => $video->is_published,
        ];
    }

    /**
     * @return array{pasien: list<array<string, mixed>>, keluarga: list<array<string, mixed>>}
     */
    public function videosForPatientPortal(): array
    {
        $pasien = [];
        $keluarga = [];

        foreach ($this->publishedVideos() as $video) {
            $row = $this->toFrontend($video);

            if ($video->category === EducationVideoCategory::Family) {
                $keluarga[] = $row;
            } else {
                $pasien[] = $row;
            }
        }

        return ['pasien' => $pasien, 'keluarga' => $keluarga];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function videosForGallery(): array
    {
        return collect($this->publishedVideos())
            ->map(fn (EducationVideo $v): array => $this->toFrontend($v))
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function allVideosForStaffGallery(): array
    {
        return EducationVideo::query()
            ->orderBy('title')
            ->get()
            ->map(fn (EducationVideo $video): array => $this->toFrontend($video))
            ->all();
    }

    public function store(array $data): EducationVideo
    {
        $slug = 'v'.(EducationVideo::query()->max('id') + 1);

        $video = EducationVideo::query()->create([
            'slug' => $slug,
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'category' => EducationVideoCategory::fromFrontendId($data['category_id']),
            'embed_url' => $data['embed_url'],
            'thumbnail_path' => $data['thumbnail_path'] ?? null,
            'duration_seconds' => 300,
            'is_published' => true,
            'created_at' => now(),
        ]);

        $this->forgetPublishedCache();

        return $video;
    }

    public function update(EducationVideo $video, array $data): EducationVideo
    {
        $video->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'category' => EducationVideoCategory::fromFrontendId($data['category_id']),
            'embed_url' => $data['embed_url'],
            'thumbnail_path' => array_key_exists('thumbnail_path', $data)
                ? $data['thumbnail_path']
                : $video->thumbnail_path,
        ]);

        $this->forgetPublishedCache();

        return $video->fresh();
    }

    public function unpublish(EducationVideo $video): EducationVideo
    {
        $video->update(['is_published' => false]);

        $this->forgetPublishedCache();

        return $video->fresh();
    }

    public function publish(EducationVideo $video): EducationVideo
    {
        $video->update(['is_published' => true]);

        $this->forgetPublishedCache();

        return $video->fresh();
    }

    public function destroy(EducationVideo $video): void
    {
        if ($video->thumbnail_path !== null && $video->thumbnail_path !== '') {
            Storage::disk('public')->delete($video->thumbnail_path);
        }

        $video->delete();

        $this->forgetPublishedCache();
    }

    private function forgetPublishedCache(): void
    {
        MasterContentCache::forget(self::CACHE_ASPECT_PUBLISHED_IDS);
    }
}
