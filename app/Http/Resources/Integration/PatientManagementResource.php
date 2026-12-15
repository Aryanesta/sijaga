<?php

namespace App\Http\Resources\Integration;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Patient */
final class PatientManagementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->slug,
            'slug' => $this->slug,
            'admission_id' => $this->activeAdmission?->id,
            'name' => $this->name,
            'medical_record' => $this->medical_record_no,
            'room_bed' => $this->room_bed,
            'age' => (int) $this->date_of_birth->age,
            'date_of_birth' => $this->date_of_birth->format('Y-m-d'),
            'gender' => $this->gender,
            'diagnosis' => $this->diagnosis,
            'procedure' => $this->procedure_type,
            'phase_status' => $this->phase_status->value,
            'status' => $this->status->value,
        ];
    }
}
