<?php

namespace Tests\Feature\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideChecklistItem;
use App\Models\Patient;
use App\Models\User;
use App\Support\Surgicare\Patient\PatientGuideContentAdminRepository;
use App\Support\Surgicare\Patient\PatientGuideTrack;
use App\Support\Surgicare\Patient\PreOperativeGuideContent;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientGuideContentAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    public function test_nurse_can_view_guide_content_index_for_each_track(): void
    {
        $nurse = User::factory()->nurse()->create();

        foreach (PatientGuideTrack::cases() as $track) {
            $this->actingAs($nurse)
                ->get(route('apps.surgicare.guide-content.index', ['track' => $track->value]))
                ->assertOk()
                ->assertSee('Simpan semua perubahan', false)
                ->assertDontSee('Simpan perubahan tab', false);
        }
    }

    public function test_patient_cannot_access_guide_content_index(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);

        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $patient->guideLogs()->create([
                'guide_type' => $guideType->value,
                'checklist_status' => 'NOT_STARTED',
            ]);
        }

        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($patientUser)
            ->get(route('apps.surgicare.guide-content.index'))
            ->assertForbidden();
    }

    public function test_nurse_can_reset_guide_content_to_defaults_for_active_track(): void
    {
        $nurse = User::factory()->nurse()->create();
        $defaults = PreOperativeGuideContent::page();
        $catalog = app(PatientGuideContentAdminRepository::class)->catalog(GuideType::PreOp);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $payload['page']['title'] = 'Judul diubah perawat';
        $payload['page']['intro'] = 'Intro diubah';

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $this->actingAs($nurse)
            ->postJson(route('apps.surgicare.guide-content.reset'), ['track' => PatientGuideTrack::PreOp->value])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('catalog.page.title', $defaults['title'])
            ->assertJsonPath('catalog.page.content.intro', $defaults['intro']);
    }

    public function test_nurse_can_update_page_title_via_sync(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);

        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $payload['page']['title'] = 'Judul Baru Pre-OP';

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('message', 'Perubahan disimpan.')
            ->assertJsonPath('catalog.page.title', 'Judul Baru Pre-OP');

        $this->assertDatabaseHas('guide_contents', [
            'guide_type' => GuideType::PreOp->value,
            'section_key' => '_page',
            'title' => 'Judul Baru Pre-OP',
        ]);
    }

    public function test_sync_rejects_empty_page_title(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $payload['page']['title'] = '';

        $response = $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);

        $errors = collect($response->json('errors'))->flatten()->implode(' ');
        $this->assertStringContainsString('judul halaman', strtolower($errors));
    }

    public function test_sync_rejects_empty_checklist_item_text_with_indonesian_message(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $this->assertNotEmpty($payload['sections']);
        $sectionTitle = $payload['sections'][0]['title'];
        $this->assertNotEmpty($payload['sections'][0]['checklist_items']);
        $payload['sections'][0]['checklist_items'][0]['item_text'] = '';

        $response = $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertUnprocessable();

        $errors = collect($response->json('errors'))->flatten()->implode(' ');
        $this->assertStringContainsString('checklist', strtolower($errors));
        $this->assertStringContainsString($sectionTitle, $errors);
        $this->assertStringNotContainsString('sections.0.checklist_items', $errors);
    }

    public function test_nurse_can_add_section_and_checklist_item(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::Family);
        $payload = $this->buildSyncPayload(PatientGuideTrack::Family, $catalog);

        $payload['sections'][] = [
            'id' => null,
            'section_key' => 'sec_test_new',
            'title' => 'Materi Uji',
            'sort_order' => 99,
            'is_published' => false,
            'summary' => 'Ringkas',
            'badge' => 'Uji',
            'topics' => [],
            'restrictions' => [],
            'checklist_items' => [
                [
                    'id' => null,
                    'item_key' => 'draft_test',
                    'item_text' => 'Saya memahami materi uji',
                    'sort_order' => 1,
                    'is_active' => true,
                    'is_master' => true,
                ],
            ],
        ];

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $this->assertDatabaseHas('guide_contents', [
            'guide_type' => GuideType::Family->value,
            'title' => 'Materi Uji',
        ]);

        $this->assertDatabaseHas('guide_checklist_items', [
            'guide_type' => GuideType::Family->value,
            'item_text' => 'Saya memahami materi uji',
        ]);
    }

    public function test_sync_retire_section_with_patient_answers_returns_clear_notice(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);

        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $patient->guideLogs()->create([
                'guide_type' => $guideType->value,
                'checklist_status' => 'NOT_STARTED',
            ]);
        }

        $patientUser = User::factory()->patient()->forPatient($patient)->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);
        $targetSection = $catalog['sections'][0];
        $sectionKey = $targetSection['section_key'];

        $item = GuideChecklistItem::query()
            ->where('guide_type', GuideType::PreOp)
            ->where('section_key', $sectionKey)
            ->where('is_master', true)
            ->firstOrFail();

        $this->actingAs($patientUser)
            ->postJson('/apps/surgicare/patient/checklist', [
                'track' => 'pre_op',
                'item_id' => $item->item_key,
                'checked' => true,
            ])
            ->assertOk();

        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $payload['sections'] = array_values(array_filter(
            $payload['sections'],
            static fn (array $section): bool => ($section['section_key'] ?? '') !== $sectionKey,
        ));

        $response = $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $notices = $response->json('notices');
        $this->assertIsArray($notices);
        $this->assertNotEmpty($notices);
        $this->assertStringContainsString('disembunyikan dari portal pasien', implode(' ', $notices));
    }

    public function test_removing_checklist_item_without_answers_deletes_row(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $section = &$payload['sections'][0];
        $removedItem = array_pop($section['checklist_items']);
        $removedId = GuideChecklistItem::query()->whereKey($removedItem['id'])->value('id');

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $this->assertDatabaseMissing('guide_checklist_items', ['id' => $removedId]);
    }

    public function test_guest_cannot_sync_guide_content(): void
    {
        $this->putJson(route('apps.surgicare.guide-content.update'), [
            'track' => PatientGuideTrack::PreOp->value,
            'page' => ['title' => 'X'],
            'sections' => [],
        ])->assertUnauthorized();
    }

    public function test_sync_renumbers_section_sort_order_to_sequential_values(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $this->assertGreaterThanOrEqual(2, count($payload['sections']));

        $payload['sections'][0]['sort_order'] = 50;
        $payload['sections'][1]['sort_order'] = 10;

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $refreshed = $repository->catalog(GuideType::PreOp);
        $orders = array_column($refreshed['sections'], 'sort_order');

        $this->assertSame(range(1, count($orders)), $orders);
    }

    public function test_sync_inserts_new_section_at_sort_order_one_and_shifts_existing(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);
        $beforeCount = count($catalog['sections']);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $newSection = [
            'id' => null,
            'section_key' => 'sec_insert_first',
            'title' => 'Materi Paling Atas',
            'sort_order' => 1,
            'is_published' => false,
            'why_important' => '',
            'summary' => '',
            'badge' => '',
            'topics' => [],
            'restrictions' => [],
            'checklist_items' => [],
        ];

        foreach ($payload['sections'] as &$section) {
            $section['sort_order']++;
        }
        unset($section);
        array_unshift($payload['sections'], $newSection);
        foreach ($payload['sections'] as $index => &$section) {
            $section['sort_order'] = $index + 1;
        }
        unset($section);

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk()
            ->assertJsonPath('catalog.sections.0.title', 'Materi Paling Atas')
            ->assertJsonPath('catalog.sections.0.sort_order', 1);

        $refreshed = $repository->catalog(GuideType::PreOp);
        $this->assertCount($beforeCount + 1, $refreshed['sections']);
        $this->assertSame('Materi Paling Atas', $refreshed['sections'][0]['title']);
        $this->assertSame(range(1, $beforeCount + 1), array_column($refreshed['sections'], 'sort_order'));

        $this->assertDatabaseHas('guide_contents', [
            'guide_type' => GuideType::PreOp->value,
            'section_key' => 'sec_insert_first',
            'title' => 'Materi Paling Atas',
            'sort_order' => 1,
        ]);
    }

    public function test_sync_moves_section_to_middle_sort_order(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideContentAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp);
        $this->assertGreaterThanOrEqual(3, count($catalog['sections']));

        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $lastIndex = count($payload['sections']) - 1;
        $movedSection = $payload['sections'][$lastIndex];
        $movedKey = $movedSection['section_key'];
        $movedTitle = $movedSection['title'];

        $ordered = $payload['sections'];
        array_splice($ordered, $lastIndex, 1);
        array_splice($ordered, 1, 0, [$movedSection]);
        foreach ($ordered as $index => &$section) {
            $section['sort_order'] = $index + 1;
        }
        unset($section);
        $payload['sections'] = $ordered;

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $refreshed = $repository->catalog(GuideType::PreOp);
        $this->assertSame($movedTitle, $refreshed['sections'][1]['title']);
        $this->assertSame($movedKey, $refreshed['sections'][1]['section_key']);
        $this->assertSame(2, $refreshed['sections'][1]['sort_order']);
        $this->assertSame(range(1, count($refreshed['sections'])), array_column($refreshed['sections'], 'sort_order'));
    }

    /**
     * @param  array<string, mixed>  $catalog
     * @return array<string, mixed>
     */
    private function buildSyncPayload(PatientGuideTrack $track, array $catalog): array
    {
        $pageContent = $catalog['page']['content'] ?? [];

        $sections = [];
        foreach ($catalog['sections'] as $section) {
            $content = $section['content'] ?? [];
            $sections[] = [
                'id' => $section['id'],
                'section_key' => $section['section_key'],
                'title' => $section['title'],
                'sort_order' => $section['sort_order'],
                'is_published' => $section['is_published'],
                'why_important' => $content['why_important'] ?? '',
                'summary' => $content['summary'] ?? '',
                'badge' => $content['badge'] ?? '',
                'topics' => $content['topics'] ?? [],
                'restrictions' => $content['restrictions'] ?? [],
                'checklist_items' => $section['checklist_items'],
            ];
        }

        return [
            'track' => $track->value,
            'page' => [
                'title' => $catalog['page']['title'],
                'is_published' => $catalog['page']['is_published'],
                'intro' => $pageContent['intro'] ?? '',
                'disclaimer' => $pageContent['disclaimer'] ?? '',
                'feedback_partial' => $pageContent['feedback_partial'] ?? '',
                'feedback_complete' => $pageContent['feedback_complete'] ?? '',
                'question_notes_title' => $pageContent['question_notes_title'] ?? '',
                'question_notes_placeholder' => $pageContent['question_notes_placeholder'] ?? '',
                'why_family_body' => $pageContent['why_family_role']['body'] ?? '',
                'why_family_points' => $pageContent['why_family_role']['points'] ?? [],
            ],
            'sections' => $sections,
        ];
    }
}
