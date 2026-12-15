<?php

namespace App\Support\Ansafe;

use App\Models\Patient;
use App\Support\Hospital\ActivePatientListRepository;

final class AnsafePatientListRepository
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

        return [
            'slug' => $patient->slug,
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            'bed' => $roomBed,
            'age' => (int) $patient->date_of_birth->age,
            'diagnosis' => $patient->diagnosis ?? '—',
            'risk' => 'rendah',
            'last_assessment_at' => null,
        ];
    }
}
