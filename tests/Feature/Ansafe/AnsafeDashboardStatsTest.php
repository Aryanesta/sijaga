<?php

namespace Tests\Feature\Ansafe;

use App\Enums\PatientStatus;
use App\Models\EducationVideo;
use App\Models\Patient;
use App\Models\User;
use App\Support\Ansafe\AnsafePatientRepository;
use App\Support\Ansafe\Patient\FamilyMonitoringContentRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeEducationSeeder;
use Database\Seeders\AnsafeFamilyMonitoringSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnsafeDashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_stats_use_active_inpatients_only(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $activeCount = Patient::query()->where('status', PatientStatus::InPatient)->count();

        $stats = app(AnsafePatientRepository::class)->dashboardStats();

        $this->assertSame($activeCount, $stats['total']);
        $this->assertArrayHasKey('education_pending', $stats);
        $this->assertArrayHasKey('family_checklist_complete', $stats);
        $this->assertArrayHasKey('published_video_count', $stats);
        $this->assertArrayNotHasKey('tinggi', $stats);
    }

    public function test_dashboard_stats_count_family_checklist_complete_for_active_patients(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeFamilyMonitoringSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientUser = User::factory()->forPatient($patientModel)->create();

        $contentRepository = app(FamilyMonitoringContentRepository::class);
        foreach ($contentRepository->allActiveItemKeys() as $itemKey) {
            $this->actingAs($patientUser)
                ->postJson(route('apps.ansafe.patient.family-monitoring.checklist.store'), [
                    'item_id' => $itemKey,
                    'checked' => true,
                ])
                ->assertOk();
        }

        $stats = app(AnsafePatientRepository::class)->dashboardStats();

        $this->assertSame(1, $stats['family_checklist_complete']);
    }

    public function test_dashboard_stats_published_video_count_matches_catalog(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $expected = EducationVideo::query()->where('is_published', true)->count();

        $stats = app(AnsafePatientRepository::class)->dashboardStats();

        $this->assertSame($expected, $stats['published_video_count']);
    }
}
