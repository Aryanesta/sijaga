<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'patient_admission_id',
    'checklist_item_id',
    'is_checked',
    'checked_at',
])]
final class AnsafeFamilyMonitoringChecklistAnswer extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_checked' => 'boolean',
            'checked_at' => 'datetime',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(PatientAdmission::class, 'patient_admission_id');
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(AnsafeFamilyMonitoringChecklistItem::class, 'checklist_item_id');
    }
}
