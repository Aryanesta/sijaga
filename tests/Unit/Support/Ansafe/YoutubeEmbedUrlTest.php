<?php

namespace Tests\Unit\Support\Ansafe;

use App\Support\Ansafe\YoutubeEmbedUrl;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class YoutubeEmbedUrlTest extends TestCase
{
    #[DataProvider('validYoutubeUrls')]
    public function test_normalize_accepts_common_youtube_url_formats(string $input, string $expected): void
    {
        $this->assertSame($expected, YoutubeEmbedUrl::normalize($input));
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function validYoutubeUrls(): array
    {
        $id = 'dQw4w9WgXcQ';
        $embed = 'https://www.youtube.com/embed/'.$id;

        return [
            'watch url' => ['https://www.youtube.com/watch?v='.$id, $embed],
            'watch with extra params' => ['https://www.youtube.com/watch?v='.$id.'&t=42s', $embed],
            'youtu.be' => ['https://youtu.be/'.$id, $embed],
            'embed url' => [$embed, $embed],
            'shorts' => ['https://www.youtube.com/shorts/'.$id, $embed],
            'bare video id' => [$id, $embed],
        ];
    }

    public function test_normalize_rejects_empty_string(): void
    {
        $this->expectException(InvalidArgumentException::class);

        YoutubeEmbedUrl::normalize('   ');
    }

    public function test_normalize_rejects_unparseable_url(): void
    {
        $this->expectException(InvalidArgumentException::class);

        YoutubeEmbedUrl::normalize('https://example.com/not-youtube');
    }

    public function test_video_id_from_stored_embed(): void
    {
        $this->assertSame(
            'M7lc1UVf-VE',
            YoutubeEmbedUrl::videoIdFromStoredEmbed('https://www.youtube.com/embed/M7lc1UVf-VE'),
        );
    }

    public function test_default_thumbnail_url(): void
    {
        $this->assertSame(
            'https://i.ytimg.com/vi/M7lc1UVf-VE/hqdefault.jpg',
            YoutubeEmbedUrl::defaultThumbnailUrl('M7lc1UVf-VE'),
        );
    }

    public function test_to_watch_url_from_embed(): void
    {
        $this->assertSame(
            'https://www.youtube.com/watch?v=M7lc1UVf-VE',
            YoutubeEmbedUrl::toWatchUrl('https://www.youtube.com/embed/M7lc1UVf-VE'),
        );
    }
}
