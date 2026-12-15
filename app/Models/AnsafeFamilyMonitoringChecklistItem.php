<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'section_key',
    'item_key',
    'item_text',
    'sort_order',
    'is_active',
])]
final class AnsafeFamilyMonitoringChecklistItem extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AnsafeFamilyMonitoringChecklistAnswer::class, 'checklist_item_id');
    }

    public function hasPatientAnswers(): bool
    {
        return $this->answers()->exists();
    }
}
