<?php

namespace Tests\Feature\Ansafe;

use App\Models\EducationVideo;
use App\Models\Patient;
use App\Models\User;
use App\Support\Ansafe\AnsafePatientRepository;
use App\Support\Ansafe\Patient\FamilyMonitoringContentAdminRepository;
use App\Support\Ansafe\Patient\FamilyMonitoringGuideContent;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeEducationSeeder;
use Database\Seeders\AnsafeFamilyMonitoringSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyMonitoringContentAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AnsafeFamilyMonitoringSeeder::class);
    }

    public function test_nurse_can_view_family_monitoring_content_index(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get(route('apps.ansafe.family-monitoring-content.index'))
            ->assertOk()
            ->assertSee('Simpan semua perubahan', false)
            ->assertSee('Kelola Materi Keluarga', false)
            ->assertDontSee('Ringkasan checklist', false);
    }

    public function test_patient_cannot_access_family_monitoring_content_index(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $patientModel = Patient::factory()->create();
        $patientUser = User::factory()->patient()->forPatient($patientModel)->create();

        $this->actingAs($patientUser)
            ->get(route('apps.ansafe.family-monitoring-content.index'))
            ->assertForbidden();
    }

    public function test_nurse_can_update_intro_why_main_steps_via_sync(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(FamilyMonitoringContentAdminRepository::class);
        $catalog = $repository->catalog();

        $payload = $this->buildSyncPayload($catalog);
        $payload['page']['intro_why_main_steps'] = [
            'Poin kustom pertama',
            'Poin kustom kedua',
        ];

        $this->actingAs($nurse)
            ->putJson(route('apps.ansafe.family-monitoring-content.update'), $payload)
            ->assertOk()
            ->assertJsonPath('catalog.page.content.intro_why.main_steps', [
                'Poin kustom pertama',
                'Poin kustom kedua',
            ]);

        $refreshed = $repository->catalog();
        $this->assertSame(
            ['Poin kustom pertama', 'Poin kustom kedua'],
            $refreshed['page']['content']['intro_why']['main_steps'] ?? [],
        );
    }

    public function test_nurse_can_reset_family_monitoring_content_to_defaults(): void
    {
        $nurse = User::factory()->nurse()->create();
        $defaults = FamilyMonitoringGuideContent::page();
        $catalog = app(FamilyMonitoringContentAdminRepository::class)->catalog();
        $payload = $this->buildSyncPayload($catalog);
        $payload['page']['intro'] = 'Intro yang diubah perawat';
        $payload['page']['title'] = 'Judul portal diubah';

        $this->actingAs($nurse)
            ->putJson(route('apps.ansafe.family-monitoring-content.update'), $payload)
            ->assertOk();

        $this->actingAs($nurse)
            ->postJson(route('apps.ansafe.family-monitoring-content.reset'))
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('catalog.page.title', $defaults['title'])
            ->assertJsonPath('catalog.page.content.intro', $defaults['intro']);

        $refreshed = app(FamilyMonitoringContentAdminRepository::class)->catalog();
        $this->assertSame($defaults['title'], $refreshed['page']['title']);
        $this->assertSame($defaults['intro'], $refreshed['page']['content']['intro'] ?? '');
    }

    public function test_nurse_can_update_page_title_via_sync(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(FamilyMonitoringContentAdminRepository::class);
        $catalog = $repository->catalog();

        $payload = $this->buildSyncPayload($catalog);
        $payload['page']['title'] = 'Judul Portal Keluarga Baru';

        $this->actingAs($nurse)
            ->putJson(route('apps.ansafe.family-monitoring-content.update'), $payload)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('catalog.page.title', 'Judul Portal Keluarga Baru');

        $this->assertDatabaseHas('ansafe_family_monitoring_sections', [
            'section_key' => '_page',
            'title' => 'Judul Portal Keluarga Baru',
        ]);
    }

    public function test_sync_rejects_empty_page_title(): void
    {
        $nurse = User::factory()->nurse()->create();
        $catalog = app(FamilyMonitoringContentAdminRepository::class)->catalog();
        $payload = $this->buildSyncPayload($catalog);
        $payload['page']['title'] = '';

        $response = $this->actingAs($nurse)
            ->putJson(route('apps.ansafe.family-monitoring-content.update'), $payload)
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);

        $errors = collect($response->json('errors'))->flatten()->implode(' ');
        $this->assertStringContainsString('judul halaman', strtolower($errors));
    }

    public function test_sync_rejects_empty_checklist_item_text(): void
    {
        $nurse = User::factory()->nurse()->create();
        $catalog = app(FamilyMonitoringContentAdminRepository::class)->catalog();
        $payload = $this->buildSyncPayload($catalog);

        if ($payload['sections'] === []) {
            $this->markTestSkipped('Seeder tidak menyediakan section materi.');
        }

        $payload['sections'][0]['checklist_items'][0]['item_text'] = '';

        $response = $this->actingAs($nurse)
            ->putJson(route('apps.ansafe.family-monitoring-content.update'), $payload)
            ->assertUnprocessable();

        $errors = collect($response->json('errors'))->flatten()->implode(' ');
        $this->assertStringContainsString('checklist', strtolower($errors));
    }

    public function test_patient_lookup_includes_family_monitoring_progress_after_checklist(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $nurse = User::factory()->nurse()->create();
        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientModel->load('activeAdmission');
        $patientUser = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($patientUser)
            ->postJson(route('apps.ansafe.patient.family-monitoring.checklist.store'), [
                'item_id' => 'fm-side-rail-1',
                'checked' => true,
            ])
            ->assertOk();

        $lookup = $this->actingAs($nurse)
            ->getJson(route('apps.ansafe.patients.lookup', ['q' => 'TEST_PASIEN_1']))
            ->assertOk();

        $lookup->assertJsonPath('patients.0.family_monitoring_status', 'in_progress');
        $label = $lookup->json('patients.0.family_monitoring_label');
        $this->assertIsString($label);
        $this->assertStringContainsString('/', $label);
    }

    public function test_patient_repository_maps_family_monitoring_fields(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $rows = app(AnsafePatientRepository::class)->forPatientListPage();

        $this->assertNotEmpty($rows);
        $this->assertArrayHasKey('family_monitoring_status', $rows[0]);
        $this->assertArrayHasKey('family_monitoring_label', $rows[0]);
        $this->assertArrayHasKey('family_monitoring_percent', $rows[0]);
        $this->assertArrayHasKey('education_video_status', $rows[0]);
        $this->assertArrayHasKey('education_video_label', $rows[0]);
        $this->assertArrayHasKey('education_video_percent', $rows[0]);
        $this->assertArrayHasKey('education_video_watched', $rows[0]);
        $this->assertArrayHasKey('education_video_total', $rows[0]);
    }

    public function test_patient_repository_reflects_education_video_progress_after_engagement(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientUser = User::factory()->forPatient($patientModel)->create();

        $totalPublished = EducationVideo::query()->where('is_published', true)->count();
        $this->assertGreaterThan(0, $totalPublished);

        $this->actingAs($patientUser)
            ->post('/apps/ansafe/patient/engagement', [
                'video_id' => 'v1',
            ])
            ->assertRedirect(route('apps.ansafe.patient.index'));

        $rows = app(AnsafePatientRepository::class)->forPatientListPage();
        $budi = collect($rows)->firstWhere('slug', 'test-pasien-1');
        $this->assertNotNull($budi);
        $this->assertSame(1, $budi['education_video_watched']);
        $this->assertSame($totalPublished, $budi['education_video_total']);
        $this->assertSame('in_progress', $budi['education_video_status']);
        $this->assertSame('1/'.$totalPublished, $budi['education_video_label']);

        $nurse = User::factory()->nurse()->create();
        $lookup = $this->actingAs($nurse)
            ->getJson(route('apps.ansafe.patients.lookup', ['q' => 'TEST_PASIEN_1']))
            ->assertOk();

        $lookup->assertJsonPath('patients.0.education_video_watched', 1);
        $lookup->assertJsonPath('patients.0.education_video_label', '1/'.$totalPublished);
    }

    /**
     * @param  array<string, mixed>  $catalog
     * @return array<string, mixed>
     */
    private function buildSyncPayload(array $catalog): array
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
