<?php

namespace App\Models;

use App\Enums\Ansafe\EducationEngagementViewer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'patient_id',
    'patient_admission_id',
    'education_video_id',
    'viewed_by',
    'recorded_at',
    'notes',
])]
final class EducationVideoEngagement extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'viewed_by' => EducationEngagementViewer::class,
            'recorded_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(EducationVideo::class, 'education_video_id');
    }
}
