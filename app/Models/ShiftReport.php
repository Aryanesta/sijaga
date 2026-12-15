<?php

namespace App\Models;

use App\Enums\Angsmart\DbShift;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'patient_id',
    'patient_admission_id',
    'nurse_id',
    'shift',
    'previous_report_id',
    'outgoing_nurse',
    'incoming_nurse',
    'report_content',
    'is_locked',
    'recorded_at',
])]
final class ShiftReport extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'shift' => DbShift::class,
            'is_locked' => 'boolean',
            'recorded_at' => 'datetime',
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

    public function previousReport(): BelongsTo
    {
        return $this->belongsTo(self::class, 'previous_report_id');
    }
}
