<?php

namespace Tests\Feature\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Models\Patient;
use App\Models\User;
use App\Support\Hospital\PatientListPagination;
use App\Support\Surgicare\SurgicareDashboardRepository;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SurgicareDashboardPaginationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    public function test_paginated_incomplete_guide_patients_limits_rows_per_page(): void
    {
        $nurse = User::factory()->nurse()->create();
        $perPage = PatientListPagination::perPage();

        for ($i = 1; $i <= $perPage + 1; $i++) {
            $this->createIncompleteGuidePatient($nurse, "Pasien Incomplete {$i}");
        }

        $repository = app(SurgicareDashboardRepository::class);
        $pageOne = $repository->paginatedIncompleteGuidePatients(1);
        $pageTwo = $repository->paginatedIncompleteGuidePatients(2);

        $this->assertSame($perPage + 1, $pageOne['meta']['total']);
        $this->assertCount($perPage, $pageOne['data']);
        $this->assertSame(1, $pageOne['meta']['current_page']);
        $this->assertSame(2, $pageOne['meta']['last_page']);

        $this->assertCount(1, $pageTwo['data']);
        $this->assertSame(2, $pageTwo['meta']['current_page']);
    }

    public function test_dashboard_incomplete_patients_data_endpoint_returns_json_pagination(): void
    {
        $nurse = User::factory()->nurse()->create();
        $perPage = PatientListPagination::perPage();

        for ($i = 1; $i <= $perPage + 1; $i++) {
            $this->createIncompleteGuidePatient($nurse, "JSON Pasien {$i}");
        }

        $response = $this->actingAs($nurse)
            ->getJson(route('apps.surgicare.dashboard.incomplete-patients.data', ['page' => 2]));

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'name',
                        'medical_record',
                        'procedure',
                        'care_phase_label',
                        'status_label',
                        'status_tone',
                        'guide_warning',
                    ],
                ],
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ]);

        $this->assertSame(2, $response->json('meta.current_page'));
        $this->assertCount(1, $response->json('data'));
    }

    private function createIncompleteGuidePatient(User $nurse, string $name): Patient
    {
        $patient = Patient::factory()->create([
            'created_by' => $nurse->id,
            'name' => $name,
        ]);

        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $patient->guideLogFor($guideType);
        }

        return $patient;
    }
}
