<?php

namespace Tests\Feature\Angsmart;

use App\Models\User;
use App\Support\Angsmart\AngsmartPatientRepository;
use Database\Seeders\DemoPatientRegistry;
use Database\Seeders\PatientDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AngsmartPatientListDemoDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_list_matches_demo_registry_slugs_only(): void
    {
        $this->seed(PatientDemoSeeder::class);

        $slugs = array_column(app(AngsmartPatientRepository::class)->patientsForFrontend(), 'slug');
        sort($slugs);

        $expected = DemoPatientRegistry::slugs();
        sort($expected);

        $this->assertSame($expected, $slugs);
    }

    public function test_patient_list_includes_handover_action_link(): void
    {
        $this->seed(PatientDemoSeeder::class);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get(route('apps.angsmart.patients.index'))
            ->assertOk()
            ->assertSee('title="Laporan keperawatan"', false)
            ->assertSee('/apps/angsmart/handover?tab=handover', false);
    }

    public function test_patient_list_includes_care_phase_labels(): void
    {
        $this->seed(PatientDemoSeeder::class);

        $rows = app(AngsmartPatientRepository::class)->patientsForFrontend();

        $this->assertNotEmpty($rows);
        $this->assertSame('INPATIENT_CARE', $rows[0]['care_phase']);
        $this->assertSame('Dalam Keperawatan', $rows[0]['care_phase_label']);
        $this->assertArrayNotHasKey('phase', $rows[0]);
    }
}
