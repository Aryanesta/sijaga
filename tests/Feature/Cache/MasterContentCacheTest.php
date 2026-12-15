<?php

namespace Tests\Feature\Cache;

use App\Models\EducationVideo;
use App\Support\Ansafe\EducationVideoRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MasterContentCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_education_published_videos_cache_clears_after_update(): void
    {
        $video = EducationVideo::factory()->create(['is_published' => true]);
        $repository = app(EducationVideoRepository::class);

        $repository->publishedVideos();

        $this->assertTrue(Cache::has('v1:ansafe:education:published_video_ids'));

        $repository->update($video, [
            'title' => 'Judul diperbarui',
            'description' => 'Deskripsi',
            'category_id' => $video->category->frontendId(),
            'embed_url' => $video->embed_url,
        ]);

        $this->assertFalse(Cache::has('v1:ansafe:education:published_video_ids'));
    }

    public function test_published_videos_cache_hit_returns_education_video_models(): void
    {
        $video = EducationVideo::factory()->create(['is_published' => true]);
        $repository = app(EducationVideoRepository::class);

        $repository->publishedVideos();

        DB::enableQueryLog();
        DB::flushQueryLog();

        $cached = $repository->publishedVideos();

        $this->assertCount(1, $cached);
        $this->assertInstanceOf(EducationVideo::class, $cached[0]);
        $this->assertSame($video->id, $cached[0]->id);
        $this->assertCount(1, DB::getQueryLog());
    }
}
