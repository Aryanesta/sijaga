<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'question_id',
    'option_text',
    'is_correct',
    'sort_order',
])]
final class GuideQuizOption extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(GuideQuizQuestion::class, 'question_id');
    }
}
