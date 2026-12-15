<?php

namespace Tests\Feature\Ansafe;

use App\Actions\Integration\Patient\DischargePatientAdmissionAction;
use App\Actions\Integration\Patient\ReadmitPatientAction;
use App\Models\AnsafeFamilyMonitoringChecklistAnswer;
use App\Models\AnsafeFamilyMonitoringChecklistItem;
use App\Models\Patient;
use App\Models\User;
use App\Support\Ansafe\Patient\FamilyMonitoringContentAdminRepository;
use App\Support\Ansafe\Patient\FamilyMonitoringContentRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeFamilyMonitoringSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientFamilyMonitoringChecklistTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_store_family_monitoring_checklist_item(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeFamilyMonitoringSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientModel->load('activeAdmission');
        $user = User::factory()->forPatient($patientModel)->create();

        $itemKey = 'fm-side-rail-1';
        $itemId = AnsafeFamilyMonitoringChecklistItem::query()->where('item_key', $itemKey)->value('id');

        $this->actingAs($user)
            ->postJson(route('apps.ansafe.patient.family-monitoring.checklist.store'), [
                'item_id' => $itemKey,
                'checked' => true,
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['progress' => ['checked', 'total', 'percent']]);

        $this->assertDatabaseHas('ansafe_family_monitoring_checklist_answers', [
            'patient_admission_id' => $patientModel->activeAdmission?->id,
            'checklist_item_id' => $itemId,
            'is_checked' => true,
        ]);
    }

    public function test_closed_admission_rejects_checklist_post(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeFamilyMonitoringSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $user = User::factory()->forPatient($patientModel)->create();

        app(DischargePatientAdmissionAction::class)->handle($patientModel);

        $this->actingAs($user)
            ->postJson(route('apps.ansafe.patient.family-monitoring.checklist.store'), [
                'item_id' => 'fm-side-rail-1',
                'checked' => true,
            ])
            ->assertStatus(422);
    }

    public function test_user_without_patient_record_cannot_post_checklist(): void
    {
        $this->seed(AnsafeFamilyMonitoringSeeder::class);

        $user = User::factory()->patient()->create();

        $this->actingAs($user)
            ->postJson(route('apps.ansafe.patient.family-monitoring.checklist.store'), [
                'item_id' => 'fm-side-rail-1',
                'checked' => true,
            ])
            ->assertForbidden();
    }

    public function test_progress_reaches_one_hundred_after_nurse_deactivates_checklist_item(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeFamilyMonitoringSeeder::class]);

        $nurse = User::factory()->nurse()->create();
        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientUser = User::factory()->forPatient($patientModel)->create();

        $adminRepository = app(FamilyMonitoringContentAdminRepository::class);
        $catalog = $adminRepository->catalog();
        $payload = $this->buildFamilyMonitoringSyncPayload($catalog);

        $deactivated = false;
        foreach ($payload['sections'] as &$section) {
            foreach ($section['checklist_items'] as &$item) {
                if ($item['is_active'] ?? true) {
                    $item['is_active'] = false;
                    $deactivated = true;
                    break 2;
                }
            }
        }
        unset($section, $item);

        $this->assertTrue($deactivated, 'Expected at least one active checklist item in seed data.');

        $this->actingAs($nurse)
            ->putJson(route('apps.ansafe.family-monitoring-content.update'), $payload)
            ->assertOk();

        $contentRepository = app(FamilyMonitoringContentRepository::class);
        $lastResponse = null;
        foreach ($contentRepository->allActiveItemKeys() as $itemKey) {
            $lastResponse = $this->actingAs($patientUser)
                ->postJson(route('apps.ansafe.patient.family-monitoring.checklist.store'), [
                    'item_id' => $itemKey,
                    'checked' => true,
                ])
                ->assertOk();
        }

        $this->assertNotNull($lastResponse);
        $lastResponse->assertJsonPath('progress.percent', 100);
    }

    public function test_readmission_starts_fresh_family_monitoring_checklist(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeFamilyMonitoringSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $user = User::factory()->forPatient($patientModel)->create();
        $firstAdmissionId = $patientModel->activeAdmission?->id;

        $this->actingAs($user)
            ->postJson(route('apps.ansafe.patient.family-monitoring.checklist.store'), [
                'item_id' => 'fm-side-rail-1',
                'checked' => true,
            ])
            ->assertOk();

        app(DischargePatientAdmissionAction::class)->handle($patientModel);
        app(ReadmitPatientAction::class)->handle($patientModel);
        $patientModel->refresh()->load('activeAdmission');

        $secondAdmissionId = $patientModel->activeAdmission?->id;
        $this->assertNotSame($firstAdmissionId, $secondAdmissionId);

        $this->actingAs($user)
            ->get(route('apps.ansafe.patient.family-monitoring'))
            ->assertOk();

        $this->assertFalse(
            AnsafeFamilyMonitoringChecklistAnswer::query()
                ->where('patient_admission_id', $secondAdmissionId)
                ->where('is_checked', true)
                ->exists(),
        );

        $this->assertTrue(
            AnsafeFamilyMonitoringChecklistAnswer::query()
                ->where('patient_admission_id', $firstAdmissionId)
                ->where('is_checked', true)
                ->exists(),
        );
    }

    /**
     * @param  array<string, mixed>  $catalog
     * @return array<string, mixed>
     */
    private function buildFamilyMonitoringSyncPayload(array $catalog): array
    {
        $pageContent = $catalog['page']['content'] ?? [];
        $introWhy = $pageContent['intro_why'] ?? [];
        $whenToCall = $pageContent['when_to_call_nurse'] ?? [];

        $sections = [];
        foreach ($catalog['sections'] as $section) {
            $sections[] = [
                'id' => $section['id'],
                'section_key' => $section['section_key'],
                'title' => $section['title'],
                'sort_order' => $section['sort_order'],
                'is_published' => $section['is_published'],
                'why_important' => $section['why_important'] ?? '',
                'topics' => $section['topics'] ?? [],
                'family_notes' => $section['family_notes'] ?? [],
                'checklist_items' => $section['checklist_items'],
            ];
        }

        return [
            'page' => [
                'title' => $catalog['page']['title'],
                'is_published' => $catalog['page']['is_published'],
                'intro' => $pageContent['intro'] ?? '',
                'disclaimer' => $pageContent['disclaimer'] ?? '',
                'intro_why_body' => $introWhy['body'] ?? '',
                'intro_why_main_steps' => $introWhy['main_steps'] ?? [],
                'when_to_call_points' => $whenToCall['points'] ?? [],
                'when_to_call_fall_paragraph' => $whenToCall['fall_paragraph'] ?? '',
                'when_to_call_principle' => $whenToCall['principle'] ?? '',
                'summary_checklist' => [],
            ],
            'sections' => $sections,
        ];
    }
}
