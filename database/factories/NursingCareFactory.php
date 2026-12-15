<?php

namespace Database\Factories;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NursingCare>
 */
class NursingCareFactory extends Factory
{
    protected $model = NursingCare::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'nurse_id' => User::factory()->nurse(),
            'care_actions' => fake()->sentence(),
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::InCare,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
