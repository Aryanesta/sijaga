<?php

namespace Database\Factories;

use App\Enums\Ansafe\EducationVideoCategory;
use App\Models\EducationVideo;
use App\Support\Ansafe\AnsafeDemoData;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<EducationVideo>
 */
class EducationVideoFactory extends Factory
{
    protected $model = EducationVideo::class;

    public function definition(): array
    {
        return [
            'slug' => Str::slug(fake()->unique()->words(3, true)),
            'title' => fake()->sentence(4),
            'category' => EducationVideoCategory::Patient,
            'embed_url' => AnsafeDemoData::demoYoutubeEmbedUrl(),
            'duration_seconds' => 180,
            'description' => fake()->paragraph(),
            'is_published' => true,
            'created_at' => now(),
        ];
    }
}
