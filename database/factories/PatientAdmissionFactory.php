<?php

namespace Database\Factories;

use App\Enums\PatientAdmissionStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PatientAdmission>
 */
class PatientAdmissionFactory extends Factory
{
    protected $model = PatientAdmission::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'status' => PatientAdmissionStatus::Active,
            'admitted_at' => now(),
            'closed_at' => null,
            'room_bed' => fake()->numerify('A-##'),
            'diagnosis' => fake()->sentence(),
            'procedure_type' => fake()->words(3, true),
        ];
    }

    public function closed(): static
    {
        return $this->state(fn (): array => [
            'status' => PatientAdmissionStatus::Closed,
            'closed_at' => now(),
        ]);
    }
}
