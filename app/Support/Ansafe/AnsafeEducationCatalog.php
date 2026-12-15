<?php

namespace App\Support\Ansafe;

use Illuminate\Support\Facades\Session;

final class AnsafeEducationCatalog
{
    private const SESSION_VIDEOS = 'ansafe.education.videos';

    private const SESSION_CATEGORIES = 'ansafe.education.categories';

    /**
     * @return list<array<string, mixed>>
     */
    public static function videos(): array
    {
        $base = self::indexById(AnsafeDemoData::educationVideos());
        $overrides = self::indexById(Session::get(self::SESSION_VIDEOS, []));

        foreach ($overrides as $id => $video) {
            $base[$id] = array_merge($base[$id] ?? [], $video);
        }

        return array_values($base);
    }

    /**
     * @return list<array{id: string, name: string}>
     */
    public static function categories(): array
    {
        $base = AnsafeDemoData::educationCategories();
        $extra = Session::get(self::SESSION_CATEGORIES, []);

        foreach ($extra as $category) {
            if (! is_array($category) || ! isset($category['id'], $category['name'])) {
                continue;
            }

            $exists = false;
            foreach ($base as $existing) {
                if ($existing['id'] === $category['id']) {
                    $exists = true;
                    break;
                }
            }

            if (! $exists) {
                $base[] = $category;
            }
        }

        return $base;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $id): ?array
    {
        foreach (self::videos() as $video) {
            if ($video['id'] === $id) {
                return $video;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function store(array $payload): string
    {
        $id = 'v_'.(string) now()->timestamp;
        $video = self::normalizeVideo(array_merge($payload, ['id' => $id]));

        $stored = Session::get(self::SESSION_VIDEOS, []);
        $stored[$id] = $video;
        Session::put(self::SESSION_VIDEOS, $stored);

        return $id;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function update(string $id, array $payload): bool
    {
        $existing = self::find($id);

        if ($existing === null) {
            return false;
        }

        $merged = array_merge($existing, $payload, ['id' => $id]);
        $video = self::normalizeVideo($merged);

        $stored = Session::get(self::SESSION_VIDEOS, []);
        $stored[$id] = $video;
        Session::put(self::SESSION_VIDEOS, $stored);

        return true;
    }

    /**
     * @param  list<array<string, mixed>>  $videos
     * @return array<string, array<string, mixed>>
     */
    private static function indexById(array $videos): array
    {
        $indexed = [];

        foreach ($videos as $video) {
            $indexed[$video['id']] = $video;
        }

        return $indexed;
    }

    /**
     * @param  array<string, mixed>  $video
     * @return array<string, mixed>
     */
    private static function normalizeVideo(array $video): array
    {
        return [
            'id' => (string) $video['id'],
            'title' => (string) ($video['title'] ?? ''),
            'description' => (string) ($video['description'] ?? ''),
            'category_id' => (string) ($video['category_id'] ?? 'pasien'),
            'duration' => (string) ($video['duration'] ?? '—'),
            'tags' => $video['tags'] ?? [],
            'thumbnail_color' => (string) ($video['thumbnail_color'] ?? 'bg-amber-100'),
            'playback_url' => $video['playback_url'] ?? null,
            'watch_events' => $video['watch_events'] ?? [],
        ];
    }
}
