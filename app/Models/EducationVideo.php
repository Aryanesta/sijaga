<?php

namespace App\Models;

use App\Enums\Ansafe\EducationVideoCategory;
use App\Support\Ansafe\YoutubeEmbedUrl;
use Database\Factories\EducationVideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'slug',
    'title',
    'category',
    'embed_url',
    'thumbnail_path',
    'duration_seconds',
    'description',
    'is_published',
])]
final class EducationVideo extends Model
{
    /** @use HasFactory<EducationVideoFactory> */
    use HasFactory;

    public const CREATED_AT = 'created_at';

    public const UPDATED_AT = 'updated_at';

    protected function casts(): array
    {
        return [
            'category' => EducationVideoCategory::class,
            'is_published' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function engagements(): HasMany
    {
        return $this->hasMany(EducationVideoEngagement::class);
    }

    public function displayThumbnailUrl(): ?string
    {
        if ($this->thumbnail_path !== null && $this->thumbnail_path !== '') {
            return Storage::disk('public')->url($this->thumbnail_path);
        }

        $videoId = YoutubeEmbedUrl::videoIdFromStoredEmbed($this->embed_url);

        if ($videoId === null) {
            return null;
        }

        return YoutubeEmbedUrl::defaultThumbnailUrl($videoId);
    }
}
