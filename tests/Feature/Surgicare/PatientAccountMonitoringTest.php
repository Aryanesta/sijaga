<?php

namespace Tests\Feature\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideChecklistItem;
use App\Models\Patient;
use App\Models\User;
use App\Support\Surgicare\Patient\PatientQuizRepository;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientAccountMonitoringTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    public function test_nurse_can_access_monitoring_index_and_detail_routes(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = $this->createPatientWithGuideLogs('monitoring-detail-patient');

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring')
            ->assertOk()
            ->assertSee('Checklist Pre-operasi', false)
            ->assertSee('Quiz Post-operasi', false)
            ->assertSee('post_op_quiz_url', false)
            ->assertSee('understanding-check?tab=post', false)
            ->assertSee('understanding-check?tab=pre', false);

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/'.$patient->slug.'/pre-operative-checklist')
            ->assertOk()
            ->assertSee('surgicare-journey-progress-nav', false);

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/'.$patient->slug.'/post-operative-checklist')
            ->assertOk();

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/'.$patient->slug.'/family-checklist')
            ->assertOk();

        $response = $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/'.$patient->slug.'/understanding-check');

        $response->assertOk()
            ->assertSee('/apps/surgicare/monitoring/'.$patient->slug.'/understanding-check?tab=post', false);
    }

    public function test_patient_cannot_access_monitoring_routes(): void
    {
        $patientUser = $this->createPortalPatientUser();

        $this->actingAs($patientUser)->get('/apps/surgicare/monitoring')->assertForbidden();
        $this->actingAs($patientUser)
            ->get('/apps/surgicare/monitoring/portal-test-patient/pre-operative-checklist')
            ->assertForbidden();
    }

    public function test_unknown_patient_slug_returns_not_found_on_monitoring_detail(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/tidak-ada/pre-operative-checklist')
            ->assertNotFound();
    }

    public function test_completed_pre_operative_checklist_and_quiz_are_reflected_for_nurse_detail(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $nurse = User::factory()->nurse()->create();

        $this->completePreOperativeChecklist($patientUser);
        $this->submitPreOperativeQuiz($patientUser);

        $patient = Patient::query()->where('slug', 'portal-test-patient')->firstOrFail();

        $this->assertDatabaseHas('patient_guide_logs', [
            'patient_id' => $patient->id,
            'guide_type' => GuideType::PreOp->value,
            'checklist_status' => 'COMPLETED',
        ]);

        $this->assertDatabaseHas('patient_guide_quiz_attempts', [
            'patient_id' => $patient->id,
            'guide_type' => GuideType::PreOp->value,
        ]);

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/'.$patient->slug.'/pre-operative-checklist')
            ->assertOk()
            ->assertViewHas('detail', fn (array $detail): bool => $detail['master_checked'] === $detail['master_total']
                && $detail['master_total'] > 0);

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/'.$patient->slug.'/understanding-check')
            ->assertOk()
            ->assertViewHas('detail', function (array $detail): bool {
                $prePhase = $detail['phases'][UnderstandingCheckPhase::PreOperative->value];

                return $detail['quiz_tab'] === 'pre'
                    && $detail['page_title'] === 'Quiz pre-op'
                    && $detail['journey_current_step_key'] === 'pre_quiz'
                    && $prePhase['completed'] === true
                    && $prePhase['answers'] !== [];
            });

        $this->actingAs($nurse)
            ->get('/apps/surgicare/monitoring/'.$patient->slug.'/understanding-check?tab=post')
            ->assertOk()
            ->assertViewHas('detail', fn (array $detail): bool => $detail['quiz_tab'] === 'post'
                && $detail['page_title'] === 'Quiz post-op'
                && $detail['journey_current_step_key'] === 'post_quiz');
    }

    private function createPatientWithGuideLogs(string $slug): Patient
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create([
            'created_by' => $nurse->id,
            'slug' => $slug,
        ]);

        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $patient->guideLogFor($guideType);
        }

        return $patient;
    }

    private function createPortalPatientUser(): User
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create([
            'created_by' => $nurse->id,
            'slug' => 'portal-test-patient',
        ]);

        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $patient->guideLogFor($guideType);
        }

        return User::factory()->patient()->forPatient($patient)->create([
            'email' => 'pasien-monitoring@rumahsakit.com',
            'username' => 'pasienmonitoring',
        ]);
    }

    private function completePreOperativeChecklist(User $user): void
    {
        foreach (GuideChecklistItem::query()->where('guide_type', GuideType::PreOp)->where('is_master', true)->pluck('item_key') as $itemId) {
            $this->actingAs($user)
                ->postJson('/apps/surgicare/patient/checklist', [
                    'track' => 'pre_op',
                    'item_id' => $itemId,
                    'checked' => true,
                ])
                ->assertOk();
        }

        $this->actingAs($user)
            ->postJson('/apps/surgicare/patient/checklist/finalize', [
                'track' => 'pre_op',
            ])
            ->assertOk();
    }

    private function submitPreOperativeQuiz(User $user): void
    {
        $quizRepository = app(PatientQuizRepository::class);
        $phase = UnderstandingCheckPhase::PreOperative;
        $answers = [];

        foreach ($quizRepository->questionsForPhase($phase) as $question) {
            $answers[$question['id']] = $question['correct'];
        }

        $this->actingAs($user)
            ->postJson('/apps/surgicare/patient/understanding-check', [
                'phase' => $phase->value,
                'answers' => $answers,
            ])
            ->assertOk();
    }
}
