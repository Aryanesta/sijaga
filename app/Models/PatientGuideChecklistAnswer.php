<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'patient_guide_log_id',
    'checklist_item_id',
    'is_checked',
    'checked_at',
])]
final class PatientGuideChecklistAnswer extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_checked' => 'boolean',
            'checked_at' => 'datetime',
        ];
    }

    public function guideLog(): BelongsTo
    {
        return $this->belongsTo(PatientGuideLog::class, 'patient_guide_log_id');
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(GuideChecklistItem::class, 'checklist_item_id');
    }
}
