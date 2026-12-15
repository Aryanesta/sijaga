<?php

namespace App\Models;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'patient_id',
    'patient_admission_id',
    'nurse_id',
    'care_actions',
    'shift',
    'care_status',
    'notes',
])]
final class NursingCare extends Model
{
    protected function casts(): array
    {
        return [
            'shift' => DbShift::class,
            'care_status' => DbNursingCareStatus::class,
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function nurse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }
}
