<?php

namespace Tests\Feature\Angsmart;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\NursingCareStatus;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use App\Support\Angsmart\NursingCareRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateNursingCareTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_update_nursing_care_status(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
            'care_actions' => 'Mobilisasi dini',
            'shift' => 'pagi',
            'status' => 'selesai',
            'notes' => 'Catatan awal',
        ]);

        $care = NursingCare::query()->where('patient_id', $patient->id)->firstOrFail();

        $this->actingAs($nurse)
            ->patch(route('apps.angsmart.patients.nursing-care.update', [$patient, $care]), [
                'status' => 'belum',
            ])
            ->assertRedirect(route('apps.angsmart.nursing-care.index', ['patient' => $patient->slug]))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('nursing_cares', [
            'id' => $care->id,
            'care_status' => DbNursingCareStatus::AwaitingAction->value,
            'notes' => 'Catatan awal',
        ]);
    }

    public function test_nurse_can_update_nursing_care_status_via_json(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
            'care_actions' => 'Mobilisasi dini',
            'shift' => 'pagi',
            'status' => 'selesai',
            'notes' => 'Catatan awal',
        ]);

        $care = NursingCare::query()->where('patient_id', $patient->id)->firstOrFail();

        $this->actingAs($nurse)
            ->patchJson(route('apps.angsmart.patients.nursing-care.update', [$patient, $care]), [
                'status' => 'belum',
            ])
            ->assertOk()
            ->assertJsonStructure(['message', 'action' => ['id', 'name', 'status']])
            ->assertJsonPath('action.status', 'belum');

        $this->assertDatabaseHas('nursing_cares', [
            'id' => $care->id,
            'care_status' => DbNursingCareStatus::AwaitingAction->value,
            'notes' => 'Catatan awal',
        ]);
    }

    public function test_update_returns_not_found_when_care_belongs_to_other_patient(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $otherPatient = Patient::query()->where('slug', '!=', $patient->slug)->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $otherPatient), [
            'care_actions' => 'Mobilisasi dini',
            'shift' => 'pagi',
            'status' => 'selesai',
        ]);

        $care = NursingCare::query()->where('patient_id', $otherPatient->id)->firstOrFail();

        $this->actingAs($nurse)
            ->patch(route('apps.angsmart.patients.nursing-care.update', [$patient, $care]), [
                'status' => 'belum',
            ])
            ->assertNotFound();
    }

    public function test_update_requires_status(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
            'care_actions' => 'Observasi TTV',
            'shift' => 'siang',
            'status' => 'dalam_proses',
        ]);

        $care = NursingCare::query()->where('patient_id', $patient->id)->firstOrFail();

        $this->actingAs($nurse)
            ->patch(route('apps.angsmart.patients.nursing-care.update', [$patient, $care]), [])
            ->assertSessionHasErrors('status');
    }

    public function test_updating_all_actions_to_selesai_sets_patient_care_status(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');

        foreach (['Observasi TTV', 'Mobilisasi dini'] as $action) {
            $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
                'care_actions' => $action,
                'shift' => 'pagi',
                'status' => 'belum',
            ]);
        }

        $cares = NursingCare::query()->where('patient_id', $patient->id)->get();
        foreach ($cares as $care) {
            $this->actingAs($nurse)->patch(route('apps.angsmart.patients.nursing-care.update', [$patient, $care]), [
                'status' => 'selesai',
            ]);
        }

        $status = app(NursingCareRepository::class)->patientCareStatus($patient->fresh(['activeAdmission', 'nursingCares']));

        $this->assertSame(NursingCareStatus::TindakanSelesai, $status);
    }
}
