<?php

namespace Tests\Feature\Angsmart;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use App\Support\Angsmart\AngsmartPatientRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AngsmartDashboardMenungguAsideTest extends TestCase
{
    use RefreshDatabase;

    public function test_menunggu_tindakan_sidebar_only_includes_pending_patients(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        NursingCare::query()->delete();

        $budi = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $budi->load('activeAdmission');
        $sari = Patient::query()->where('slug', 'test-pasien-2')->firstOrFail();
        $sari->load('activeAdmission');

        NursingCare::query()->create([
            'patient_id' => $budi->id,
            'patient_admission_id' => $budi->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Handover pending uji',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::AwaitingAction,
        ]);

        NursingCare::query()->create([
            'patient_id' => $sari->id,
            'patient_admission_id' => $sari->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Observasi TTV',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::Completed,
        ]);

        $sidebar = app(AngsmartPatientRepository::class)->menungguTindakanSidebar();

        $this->assertCount(1, $sidebar);
        $this->assertSame('test-pasien-1', $sidebar[0]['slug']);
        $this->assertSame('Menunggu Tindakan', $sidebar[0]['care_status_label']);
        $this->assertNotContains('test-pasien-2', array_column($sidebar, 'slug'));
    }

    public function test_dashboard_replaces_quick_access_with_sidebar_and_monitoring_table(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/angsmart')
            ->assertOk()
            ->assertDontSee('Akses Cepat', false)
            ->assertSee('Pasien Menunggu Tindakan', false)
            ->assertSee('Status Asuhan Keperawatan', false);
    }
}
