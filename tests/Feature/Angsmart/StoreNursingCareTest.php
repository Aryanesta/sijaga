<?php

namespace Tests\Feature\Angsmart;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreNursingCareTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_store_nursing_care_with_admission_id(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');

        $this->actingAs($nurse)
            ->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
                'care_actions' => 'Mobilisasi dini',
                'shift' => 'pagi',
                'status' => 'menunggu_tindakan',
                'notes' => 'Catatan uji',
            ])
            ->assertRedirect(route('apps.angsmart.nursing-care.index', ['patient' => $patient->slug]));

        $this->assertDatabaseHas('nursing_cares', [
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'care_actions' => 'Mobilisasi dini',
            'nurse_id' => $nurse->id,
        ]);
    }

    public function test_storing_same_care_action_updates_existing_row(): void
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
            'notes' => 'Catatan diperbarui',
        ]);

        $this->assertDatabaseCount('nursing_cares', 1);
        $this->assertDatabaseHas('nursing_cares', [
            'patient_id' => $patient->id,
            'care_actions' => 'Mobilisasi dini',
            'notes' => 'Catatan diperbarui',
        ]);
    }

    public function test_nursing_care_store_requires_care_actions(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)
            ->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
                'shift' => 'pagi',
                'status' => 'dalam_asuhan',
            ])
            ->assertSessionHasErrors('care_actions');
    }
}
