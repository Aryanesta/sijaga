<?php

namespace App\Models;

use App\Enums\Surgicare\GuideType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'guide_type',
    'question_key',
    'question_text',
    'metadata',
    'sort_order',
    'is_active',
])]
final class GuideQuizQuestion extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'guide_type' => GuideType::class,
            'metadata' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(GuideQuizOption::class, 'question_id')->orderBy('sort_order');
    }
}
