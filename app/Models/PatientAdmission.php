<?php

namespace App\Models;

use App\Enums\PatientAdmissionStatus;
use Database\Factories\PatientAdmissionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @use HasFactory<PatientAdmissionFactory> */
#[Fillable([
    'patient_id',
    'status',
    'admitted_at',
    'closed_at',
    'room_bed',
    'diagnosis',
    'procedure_type',
])]
final class PatientAdmission extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => PatientAdmissionStatus::class,
            'admitted_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<PatientAdmission>  $query
     * @return Builder<PatientAdmission>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', PatientAdmissionStatus::Active);
    }

    /**
     * @param  Builder<PatientAdmission>  $query
     * @return Builder<PatientAdmission>
     */
    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', PatientAdmissionStatus::Closed);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
