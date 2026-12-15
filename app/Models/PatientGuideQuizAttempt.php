<?php

namespace App\Models;

use App\Enums\Surgicare\GuideType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'patient_id',
    'patient_admission_id',
    'guide_type',
    'patient_guide_log_id',
    'total_score',
    'max_score',
    'verification_status',
    'reviewed_by_user_id',
    'reviewed_at',
    'submitted_at',
])]
final class PatientGuideQuizAttempt extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'guide_type' => GuideType::class,
            'reviewed_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(PatientGuideQuizAnswer::class, 'quiz_attempt_id');
    }
}
