<?php

namespace App\Models;

use App\Enums\Surgicare\GuideType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'guide_type',
    'item_key',
    'section_key',
    'item_text',
    'sort_order',
    'is_active',
    'is_master',
])]
final class GuideChecklistItem extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'guide_type' => GuideType::class,
            'is_active' => 'boolean',
            'is_master' => 'boolean',
        ];
    }

    public function answers(): HasMany
    {
        return $this->hasMany(PatientGuideChecklistAnswer::class, 'checklist_item_id');
    }
}
