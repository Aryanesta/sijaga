<?php

namespace Database\Factories;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    protected $model = Patient::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'medical_record_no' => fake()->unique()->numerify('######'),
            'name' => $name,
            'date_of_birth' => fake()->dateTimeBetween('-80 years', '-18 years'),
            'gender' => fake()->randomElement(['M', 'F']),
            'room_bed' => fake()->optional()->numerify('A-##'),
            'diagnosis' => fake()->optional()->sentence(),
            'procedure_type' => fake()->optional()->words(3, true),
            'phase_status' => PatientCarePhase::InpatientCare,
            'status' => PatientStatus::InPatient,
            'created_by' => User::factory()->nurse(),
        ];
    }

    public function discharged(): static
    {
        return $this->state(fn (): array => [
            'phase_status' => PatientCarePhase::Discharged,
            'status' => PatientStatus::Discharged,
        ]);
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Patient $patient): void {
            if ($patient->admissions()->exists()) {
                return;
            }

            PatientAdmission::query()->create([
                'patient_id' => $patient->id,
                'status' => $patient->status === PatientStatus::Discharged
                    ? PatientAdmissionStatus::Closed
                    : PatientAdmissionStatus::Active,
                'admitted_at' => now(),
                'closed_at' => $patient->status === PatientStatus::Discharged ? now() : null,
                'room_bed' => $patient->room_bed,
                'diagnosis' => $patient->diagnosis,
                'procedure_type' => $patient->procedure_type,
            ]);
        });
    }
}
