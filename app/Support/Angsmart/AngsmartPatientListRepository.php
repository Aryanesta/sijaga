<?php

namespace App\Support\Angsmart;

use App\Models\Patient;
use App\Support\Hospital\ActivePatientListRepository;

final class AngsmartPatientListRepository
{
    public function __construct(
        private readonly ActivePatientListRepository $activePatients,
    ) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function forFrontend(): array
    {
        return array_map(
            fn (Patient $patient): array => $this->mapPatient($patient),
            $this->activePatients->activePatients(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function mapPatient(Patient $patient): array
    {
        $roomBed = $patient->room_bed ?? '—';
        $bed = str_contains($roomBed, '/') ? trim(explode('/', $roomBed)[1] ?? $roomBed) : $roomBed;

        return [
            'slug' => $patient->slug,
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            'bed' => $bed,
            'age' => (int) $patient->date_of_birth->age,
            'diagnosis' => $patient->diagnosis ?? '—',
            'care_phase' => $patient->phase_status->value,
            'care_phase_label' => $patient->phase_status->label(),
            'care_status' => 'dalam_asuhan',
        ];
    }
}
