<?php

namespace Tests\Feature\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Models\Patient;
use App\Models\User;
use App\Support\Surgicare\SurgicareDashboardRepository;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SurgicareModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    public function test_guest_cannot_access_surgicare_dashboard(): void
    {
        $this->get('/apps/surgicare')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_surgicare_routes(): void
    {
        $user = User::factory()->nurse()->create();

        $this->actingAs($user)->get('/apps/surgicare')->assertOk();
        $this->actingAs($user)->get('/apps/surgicare/patients')->assertOk();
        $this->actingAs($user)
            ->get('/apps/surgicare/monitoring')
            ->assertOk()
            ->assertSee('Cari nama pasien', false);
    }

    public function test_removed_patient_checklist_detail_routes_return_not_found(): void
    {
        $user = User::factory()->nurse()->create();

        $this->actingAs($user)
            ->get('/apps/surgicare/patients/test-pasien-1/pre-op-checklist')
            ->assertNotFound();
        $this->actingAs($user)
            ->get('/apps/surgicare/patients/test-pasien-1/post-op-checklist')
            ->assertNotFound();
    }

    public function test_dashboard_lists_active_patients_with_incomplete_guide(): void
    {
        $nurse = User::factory()->nurse()->create(['name' => 'Ns. Dashboard Test']);
        $patient = Patient::factory()->create([
            'created_by' => $nurse->id,
            'name' => 'Pasien Guide Belum Lengkap',
            'medical_record_no' => '112233',
        ]);

        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $patient->guideLogFor($guideType);
        }

        $this->actingAs($nurse)
            ->get('/apps/surgicare')
            ->assertOk()
            ->assertSee('Pasien Belum Menyelesaikan Guide')
            ->assertSee('Pasien Guide Belum Lengkap')
            ->assertSee('112233')
            ->assertDontSee('TEST_PASIEN_1');
    }

    public function test_dashboard_stats_and_table_exclude_fully_completed_guide_patients(): void
    {
        $nurse = User::factory()->nurse()->create();
        $incomplete = Patient::factory()->create([
            'created_by' => $nurse->id,
            'name' => 'Pasien Incomplete',
        ]);
        $complete = Patient::factory()->create([
            'created_by' => $nurse->id,
            'name' => 'Pasien Complete',
        ]);

        foreach ([$incomplete, $complete] as $patient) {
            foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
                $patient->guideLogFor($guideType);
            }
        }

        $this->markAllGuidesComplete($complete);

        $stats = app(SurgicareDashboardRepository::class)->stats();

        $this->assertSame(2, $stats['total_bedah']);
        $this->assertSame(1, $stats['alert_aktif']);
        $this->assertSame(1, $stats['pasien_baca_guide']);

        $rows = app(SurgicareDashboardRepository::class)->incompleteGuidePatients();
        $this->assertCount(1, $rows);
        $this->assertSame('Pasien Incomplete', $rows[0]['name']);

        $this->actingAs($nurse)
            ->get('/apps/surgicare')
            ->assertOk()
            ->assertSee('Pasien Incomplete')
            ->assertDontSee('Pasien Complete');
    }

    private function markAllGuidesComplete(Patient $patient): void
    {
        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $log = $patient->guideLogFor($guideType);
            $log->update([
                'checklist_status' => 'COMPLETED',
                'checklist_completed_at' => now(),
            ]);
        }
    }
}
