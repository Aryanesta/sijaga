<?php

namespace Tests\Feature\Angsmart;

use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestroyNursingCareTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_delete_latest_nursing_care_row_for_action(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');

        $payload = [
            'care_actions' => 'Mobilisasi dini',
            'shift' => 'pagi',
            'status' => 'belum',
            'notes' => 'Catatan awal',
        ];

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), $payload);
        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
            ...$payload,
            'status' => 'selesai',
            'notes' => 'Catatan terbaru',
        ]);

        $this->assertDatabaseCount('nursing_cares', 1);

        $care = NursingCare::query()->where('patient_id', $patient->id)->firstOrFail();

        $this->actingAs($nurse)
            ->delete(route('apps.angsmart.patients.nursing-care.destroy', [$patient, $care]))
            ->assertRedirect(route('apps.angsmart.nursing-care.index', ['patient' => $patient->slug]));

        $this->assertDatabaseMissing('nursing_cares', ['id' => $care->id]);
    }

    public function test_nurse_can_delete_nursing_care_via_json(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
            'care_actions' => 'Mobilisasi dini',
            'shift' => 'pagi',
            'status' => 'belum',
        ]);

        $care = NursingCare::query()->where('patient_id', $patient->id)->firstOrFail();

        $this->actingAs($nurse)
            ->deleteJson(route('apps.angsmart.patients.nursing-care.destroy', [$patient, $care]))
            ->assertOk()
            ->assertJsonStructure(['message', 'id'])
            ->assertJsonPath('id', (string) $care->id);

        $this->assertDatabaseMissing('nursing_cares', ['id' => $care->id]);
    }

    public function test_destroy_returns_not_found_when_care_belongs_to_other_patient(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $otherPatient = Patient::query()->where('slug', '!=', $patient->slug)->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $otherPatient), [
            'care_actions' => 'Mobilisasi dini',
            'shift' => 'pagi',
            'status' => 'belum',
        ]);

        $care = NursingCare::query()->where('patient_id', $otherPatient->id)->firstOrFail();

        $this->actingAs($nurse)
            ->delete(route('apps.angsmart.patients.nursing-care.destroy', [$patient, $care]))
            ->assertNotFound();
    }
}
