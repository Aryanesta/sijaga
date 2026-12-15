<?php

namespace Tests\Feature\Angsmart;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NursingCarePanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_lists_stored_nursing_action(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
            'care_actions' => 'Cek luka operasi',
            'shift' => 'siang',
            'status' => 'dalam_asuhan',
        ]);

        $this->actingAs($nurse)
            ->get(route('apps.angsmart.patients.nursing-care.panel', $patient))
            ->assertOk()
            ->assertSee('Cek luka operasi', false);
    }

    public function test_panel_does_not_show_nursing_diagnosis_tab(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)
            ->get(route('apps.angsmart.patients.nursing-care.panel', $patient))
            ->assertOk()
            ->assertSee('Input Tindakan Keperawatan', false)
            ->assertDontSee('Diagnosa Keperawatan', false);
    }
}
