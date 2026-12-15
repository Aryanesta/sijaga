<?php

namespace App\Http\Resources\Integration;

use App\Models\PatientAdmission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PatientAdmission */
final class PatientAdmissionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'admission_id' => $this->id,
            'patient_id' => $this->patient_id,
            'status' => $this->status->value,
            'admitted_at' => $this->admitted_at?->toIso8601String(),
            'closed_at' => $this->closed_at?->toIso8601String(),
            'room_bed' => $this->room_bed,
            'diagnosis' => $this->diagnosis,
            'procedure_type' => $this->procedure_type,
        ];
    }
}
