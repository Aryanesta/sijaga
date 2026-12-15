<?php

namespace App\Models;

use App\Enums\Surgicare\GuideType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'guide_type',
    'section_key',
    'title',
    'content',
    'sort_order',
    'is_published',
])]
final class GuideContent extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'guide_type' => GuideType::class,
            'content' => 'array',
            'is_published' => 'boolean',
            'updated_at' => 'datetime',
        ];
    }
}
