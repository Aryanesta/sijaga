<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'section_key',
    'title',
    'content',
    'sort_order',
    'is_published',
    'updated_at',
])]
final class AnsafeFamilyMonitoringSection extends Model
{
    public const UPDATED_AT = 'updated_at';

    public const CREATED_AT = null;

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
            'updated_at' => 'datetime',
        ];
    }

    public function checklistItems(): HasMany
    {
        return $this->hasMany(AnsafeFamilyMonitoringChecklistItem::class, 'section_key', 'section_key');
    }
}
