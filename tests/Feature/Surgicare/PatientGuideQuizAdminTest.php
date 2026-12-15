<?php

namespace Tests\Feature\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideQuizOption;
use App\Models\GuideQuizQuestion;
use App\Models\Patient;
use App\Models\PatientGuideQuizAnswer;
use App\Models\PatientGuideQuizAttempt;
use App\Models\User;
use App\Support\Surgicare\Patient\PatientGuideQuizAdminRepository;
use App\Support\Surgicare\Patient\PatientGuideTrack;
use App\Support\Surgicare\Patient\UnderstandingCheckContent;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientGuideQuizAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    public function test_nurse_can_view_guide_quiz_index_for_pre_and_post_op(): void
    {
        $nurse = User::factory()->nurse()->create();

        foreach ([PatientGuideTrack::PreOp, PatientGuideTrack::PostOp] as $track) {
            $this->actingAs($nurse)
                ->get(route('apps.surgicare.guide-quiz.index', ['track' => $track->value]))
                ->assertOk();
        }
    }

    public function test_patient_cannot_access_guide_quiz_index(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);

        foreach ([GuideType::PreOp, GuideType::PostOp] as $guideType) {
            $patient->guideLogs()->create([
                'guide_type' => $guideType->value,
                'checklist_status' => 'NOT_STARTED',
            ]);
        }

        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($patientUser)
            ->get(route('apps.surgicare.guide-quiz.index'))
            ->assertForbidden();
    }

    public function test_nurse_can_reset_guide_quiz_to_defaults_for_active_track(): void
    {
        $nurse = User::factory()->nurse()->create();
        $defaults = UnderstandingCheckContent::questionsForPhase(UnderstandingCheckPhase::PreOperative);
        $reviewRoute = 'apps.surgicare.patient.pre-operative';
        $repository = app(PatientGuideQuizAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp, $reviewRoute);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $payload['questions'][0]['question_text'] = 'Pertanyaan diubah untuk reset test';

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertOk();

        $this->actingAs($nurse)
            ->postJson(route('apps.surgicare.guide-quiz.reset'), ['track' => PatientGuideTrack::PreOp->value])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('catalog.questions.0.question_text', $defaults[0]['prompt']);
    }

    public function test_nurse_can_update_question_text(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideQuizAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp, 'apps.surgicare.patient.pre-operative');
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $payload['questions'][0]['question_text'] = 'Pertanyaan diperbarui';

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertOk()
            ->assertJsonPath('catalog.questions.0.question_text', 'Pertanyaan diperbarui');
    }

    public function test_sync_rejects_question_without_exactly_one_correct_option(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideQuizAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp, 'apps.surgicare.patient.pre-operative');
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        foreach ($payload['questions'][0]['options'] as &$option) {
            $option['is_correct'] = false;
        }
        unset($option);

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_sync_rolls_back_when_removing_answered_option(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);
        $patient->guideLogFor(GuideType::PreOp);

        $question = GuideQuizQuestion::query()->where('guide_type', GuideType::PreOp)->firstOrFail();
        $option = GuideQuizOption::query()->where('question_id', $question->id)->firstOrFail();
        $originalText = $question->question_text;

        $attempt = PatientGuideQuizAttempt::query()->create([
            'patient_id' => $patient->id,
            'guide_type' => GuideType::PreOp,
            'total_score' => 1,
            'max_score' => 1,
            'submitted_at' => now(),
        ]);

        PatientGuideQuizAnswer::query()->create([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'selected_option_id' => $option->id,
            'is_correct' => true,
        ]);

        $repository = app(PatientGuideQuizAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp, 'apps.surgicare.patient.pre-operative');
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        foreach ($payload['questions'] as &$questionPayload) {
            if ((int) $questionPayload['id'] === $question->id) {
                $questionPayload['question_text'] = 'Seharusnya tidak tersimpan';
                $questionPayload['options'] = array_values(array_filter(
                    $questionPayload['options'],
                    static fn (array $row): bool => (int) ($row['id'] ?? 0) !== $option->id,
                ));
            }
        }
        unset($questionPayload);

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertUnprocessable();

        $this->assertDatabaseHas('guide_quiz_questions', [
            'id' => $question->id,
            'question_text' => $originalText,
        ]);

        $this->assertDatabaseHas('guide_quiz_options', ['id' => $option->id]);
    }

    public function test_nurse_can_add_new_question_with_placeholder_options(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideQuizAdminRepository::class);
        $reviewRoute = 'apps.surgicare.patient.pre-operative';
        $catalog = $repository->catalog(GuideType::PreOp, $reviewRoute);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $payload['questions'][] = [
            'id' => null,
            'question_key' => 'draft_test_new',
            'question_text' => 'Pertanyaan uji baru',
            'sort_order' => 99,
            'is_active' => true,
            'feedback_correct' => '',
            'feedback_incorrect' => '',
            'review_route' => $reviewRoute,
            'options' => [
                ['id' => null, 'option_text' => 'Pilihan 1', 'is_correct' => true, 'sort_order' => 1],
                ['id' => null, 'option_text' => 'Pilihan 2', 'is_correct' => false, 'sort_order' => 2],
                ['id' => null, 'option_text' => 'Pilihan 3', 'is_correct' => false, 'sort_order' => 3],
                ['id' => null, 'option_text' => 'Pilihan 4', 'is_correct' => false, 'sort_order' => 4],
            ],
        ];

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->assertDatabaseHas('guide_quiz_questions', [
            'guide_type' => GuideType::PreOp->value,
            'question_text' => 'Pertanyaan uji baru',
        ]);
    }

    public function test_removing_unanswered_question_deletes_row(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideQuizAdminRepository::class);
        $catalog = $repository->catalog(GuideType::PreOp, 'apps.surgicare.patient.pre-operative');
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $removed = array_pop($payload['questions']);
        $removedId = (int) $removed['id'];

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertOk();

        $this->assertDatabaseMissing('guide_quiz_questions', ['id' => $removedId]);
    }

    public function test_sync_renumbers_question_sort_order_to_sequential_values(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideQuizAdminRepository::class);
        $reviewRoute = 'apps.surgicare.patient.pre-operative';
        $catalog = $repository->catalog(GuideType::PreOp, $reviewRoute);
        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $this->assertGreaterThanOrEqual(2, count($payload['questions']));

        $payload['questions'][0]['sort_order'] = 50;
        $payload['questions'][1]['sort_order'] = 10;

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertOk();

        $refreshed = $repository->catalog(GuideType::PreOp, $reviewRoute);
        $orders = array_column($refreshed['questions'], 'sort_order');

        $this->assertSame(range(1, count($orders)), $orders);
    }

    public function test_sync_moves_question_to_middle_sort_order(): void
    {
        $nurse = User::factory()->nurse()->create();
        $repository = app(PatientGuideQuizAdminRepository::class);
        $reviewRoute = 'apps.surgicare.patient.pre-operative';
        $catalog = $repository->catalog(GuideType::PreOp, $reviewRoute);
        $this->assertGreaterThanOrEqual(3, count($catalog['questions']));

        $payload = $this->buildSyncPayload(PatientGuideTrack::PreOp, $catalog);
        $lastIndex = count($payload['questions']) - 1;
        $movedQuestion = $payload['questions'][$lastIndex];
        $movedKey = $movedQuestion['question_key'];
        $movedText = $movedQuestion['question_text'];

        $ordered = $payload['questions'];
        array_splice($ordered, $lastIndex, 1);
        array_splice($ordered, 1, 0, [$movedQuestion]);
        foreach ($ordered as $index => &$question) {
            $question['sort_order'] = $index + 1;
        }
        unset($question);
        $payload['questions'] = $ordered;

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-quiz.update'), $payload)
            ->assertOk();

        $refreshed = $repository->catalog(GuideType::PreOp, $reviewRoute);
        $this->assertSame($movedText, $refreshed['questions'][1]['question_text']);
        $this->assertSame($movedKey, $refreshed['questions'][1]['question_key']);
        $this->assertSame(2, $refreshed['questions'][1]['sort_order']);
        $this->assertSame(range(1, count($refreshed['questions'])), array_column($refreshed['questions'], 'sort_order'));
    }

    /**
     * @param  array<string, mixed>  $catalog
     * @return array<string, mixed>
     */
    private function buildSyncPayload(PatientGuideTrack $track, array $catalog): array
    {
        return [
            'track' => $track->value,
            'questions' => $catalog['questions'],
        ];
    }
}
