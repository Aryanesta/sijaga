<?php

namespace Tests\Feature\Ansafe;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnsafePatientLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_lookup_finds_patient_by_medical_record(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-2')->firstOrFail();

        $this->actingAs($nurse)
            ->getJson('/apps/ansafe/patients/lookup?q='.$patient->medical_record_no)
            ->assertOk()
            ->assertJsonPath('patients.0.slug', 'test-pasien-2');
    }

    public function test_patient_cannot_access_lookup(): void
    {
        $patient = User::factory()->patient()->create();

        $this->actingAs($patient)
            ->getJson('/apps/ansafe/patients/lookup?q=test')
            ->assertForbidden();
    }
}
