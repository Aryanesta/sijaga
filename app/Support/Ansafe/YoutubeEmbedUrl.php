<?php

namespace App\Support\Ansafe;

use InvalidArgumentException;

final class YoutubeEmbedUrl
{
    /**
     * @throws InvalidArgumentException
     */
    public static function normalize(string $input): string
    {
        $trimmed = trim($input);

        if ($trimmed === '') {
            throw new InvalidArgumentException('Link YouTube tidak boleh kosong.');
        }

        $videoId = self::extractVideoId($trimmed);

        if ($videoId === null) {
            throw new InvalidArgumentException('Link YouTube tidak valid.');
        }

        return 'https://www.youtube.com/embed/'.$videoId;
    }

    public static function videoIdFromStoredEmbed(string $embedUrl): ?string
    {
        return self::extractVideoId(trim($embedUrl));
    }

    public static function defaultThumbnailUrl(string $videoId): string
    {
        return 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg';
    }

    public static function toWatchUrl(string $embedUrl): string
    {
        $videoId = self::videoIdFromStoredEmbed($embedUrl);

        if ($videoId === null) {
            return $embedUrl;
        }

        return 'https://www.youtube.com/watch?v='.$videoId;
    }

    private static function extractVideoId(string $url): ?string
    {
        if (preg_match('#^[\w-]{11}$#', $url) === 1) {
            return $url;
        }

        if (! str_contains($url, '://') && ! str_starts_with($url, '//')) {
            $url = 'https://'.$url;
        }

        $parts = parse_url($url);

        if ($parts === false || ! isset($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '';

        if (str_contains($host, 'youtu.be')) {
            $id = ltrim($path, '/');

            return self::sanitizeId($id);
        }

        if (! str_contains($host, 'youtube.com') && ! str_contains($host, 'youtube-nocookie.com')) {
            return null;
        }

        if (str_starts_with($path, '/embed/')) {
            $id = substr($path, strlen('/embed/'));

            return self::sanitizeId($id);
        }

        if ($path === '/watch' || str_starts_with($path, '/watch/')) {
            if (isset($parts['query'])) {
                parse_str($parts['query'], $query);

                if (isset($query['v']) && is_string($query['v'])) {
                    return self::sanitizeId($query['v']);
                }
            }

            return null;
        }

        if (str_starts_with($path, '/shorts/')) {
            $id = substr($path, strlen('/shorts/'));

            return self::sanitizeId($id);
        }

        return null;
    }

    private static function sanitizeId(string $raw): ?string
    {
        $id = strtok($raw, '?&/');

        if ($id === false || $id === '') {
            return null;
        }

        if (preg_match('#^[\w-]{11}$#', $id) !== 1) {
            return null;
        }

        return $id;
    }
}
