<?php

namespace App\Models;

use App\Enums\Surgicare\GuideType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'patient_id',
    'guide_content_id',
    'guide_type',
    'is_read',
    'read_at',
    'checklist_status',
    'checklist_completed_at',
    'checked_by_nurse',
    'confirmed_by_user_id',
    'patient_admission_id',
])]
final class PatientGuideLog extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'guide_type' => GuideType::class,
            'is_read' => 'boolean',
            'read_at' => 'datetime',
            'checklist_completed_at' => 'datetime',
            'checked_by_nurse' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function patientAdmission(): BelongsTo
    {
        return $this->belongsTo(PatientAdmission::class);
    }

    public function checklistAnswers(): HasMany
    {
        return $this->hasMany(PatientGuideChecklistAnswer::class);
    }
}
