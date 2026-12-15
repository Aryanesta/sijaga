<?php

namespace Tests\Feature\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideChecklistItem;
use App\Models\GuideContent;
use App\Models\GuideQuizQuestion;
use App\Models\Patient;
use App\Models\PatientGuideChecklistAnswer;
use App\Models\User;
use App\Support\Surgicare\Patient\GuideSectionDisplayLetter;
use App\Support\Surgicare\Patient\PatientGuideContentAdminRepository;
use App\Support\Surgicare\Patient\PatientGuideContentRepository;
use App\Support\Surgicare\Patient\PatientGuideTrack;
use App\Support\Surgicare\Patient\PatientQuizRepository;
use App\Support\Surgicare\Patient\UnderstandingCheckContent;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    public function test_patient_can_access_surgicare_patient_portal_pages(): void
    {
        $patient = $this->createPortalPatientUser();

        $this->actingAs($patient)->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('clinical-patient-portal-ambient', false)
            ->assertSee('portal-background-decor--surgicare', false)
            ->assertSee('max-w-2xl', false)
            ->assertSee('aria-label="Buka profil"', false)
            ->assertSee('Keluar', false)
            ->assertSee('aria-label="Pemilih aplikasi"', false)
            ->assertSee('Pemilih aplikasi', false);
        $this->actingAs($patient)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee('max-w-2xl', false)
            ->assertSee('aria-label="Kembali ke beranda"', false)
            ->assertSee('<h1', false)
            ->assertSee('Sebelum Operasi', false)
            ->assertSee('Pre checklist', false)
            ->assertDontSee('Kembali ke Dashboard', false);
        $this->actingAs($patient)
            ->get('/apps/surgicare/patient/post-operative')
            ->assertRedirect('/apps/surgicare/patient/understanding-check/pre-operative')
            ->assertSessionHas('portal_access_denied');
        $this->actingAs($patient)
            ->get('/apps/surgicare/patient/family-support')
            ->assertOk()
            ->assertDontSee('Kembali ke Dashboard', false)
            ->assertDontSee('Lanjut ke Cek Pemahaman', false)
            ->assertDontSee(route('apps.surgicare.patient.understanding-check.pre-operative'), false);
        $this->actingAs($patient)
            ->get('/apps/surgicare/patient/understanding-check')
            ->assertRedirect('/apps/surgicare/patient/pre-operative')
            ->assertSessionHas('portal_access_denied');
    }

    public function test_pre_operative_education_shows_position_letter_not_section_key(): void
    {
        $patient = $this->createPortalPatientUser();
        $publishedCount = GuideContent::query()
            ->where('guide_type', GuideType::PreOp)
            ->where('section_key', '!=', '_page')
            ->where('is_published', true)
            ->count();
        $position = $publishedCount + 1;

        GuideContent::query()->create([
            'guide_type' => GuideType::PreOp,
            'section_key' => 'sec_test_long',
            'title' => 'Materi Uji Badge Portal',
            'content' => ['topics' => []],
            'sort_order' => $position,
            'is_published' => true,
        ]);

        $expectedLetter = GuideSectionDisplayLetter::fromListPosition($position);

        $page = app(PatientGuideContentRepository::class)->educationPage(GuideType::PreOp);
        $lastBlock = collect($page['blocks'])->last();
        $this->assertSame('sec_test_long', $lastBlock['key']);
        $this->assertSame($expectedLetter, $lastBlock['display_letter']);

        $this->actingAs($patient)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee('Materi Uji Badge Portal');
    }

    public function test_post_operative_guide_page_does_not_show_footer_dashboard_link(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);
        $this->submitPreOperativeQuiz($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/post-operative')
            ->assertOk()
            ->assertDontSee('Kembali ke Dashboard', false);
    }

    public function test_understanding_check_unlocks_after_pre_operative_checklist_complete(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);

        $firstPrompt = UnderstandingCheckContent::questionsForPhase(UnderstandingCheckPhase::PreOperative)[0]['prompt'];

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check/pre-operative')
            ->assertOk()
            ->assertSee('Penting', false)
            ->assertSee(UnderstandingCheckContent::disclaimer(), false)
            ->assertDontSee('Sudah paham?', false)
            ->assertSee($firstPrompt, false)
            ->assertSee('Kirim jawaban', false)
            ->assertSee('data-quiz-progress-anchor', false);
    }

    public function test_understanding_check_shows_fallback_questions_when_db_quiz_empty(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);

        GuideQuizQuestion::query()->where('guide_type', GuideType::PreOp)->delete();

        $firstPrompt = UnderstandingCheckContent::questionsForPhase(UnderstandingCheckPhase::PreOperative)[0]['prompt'];

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check/pre-operative')
            ->assertOk()
            ->assertSee($firstPrompt, false);
    }

    public function test_understanding_check_submit_scores_pre_operative_questions_only(): void
    {
        $user = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($user);

        $quizRepository = app(PatientQuizRepository::class);
        $phase = UnderstandingCheckPhase::PreOperative;

        $answers = [];
        foreach ($quizRepository->questionsForPhase($phase) as $question) {
            $answers[$question['id']] = $question['correct'];
        }

        $response = $this->actingAs($user)
            ->postJson('/apps/surgicare/patient/understanding-check', [
                'phase' => $phase->value,
                'answers' => $answers,
            ]);

        $response->assertOk();
        $response->assertJson([
            'ok' => true,
            'total' => count($answers),
            'understanding_good' => true,
            'phase' => $phase->value,
        ]);
        $response->assertJsonPath('score', count($answers));

        $this->assertDatabaseHas('patient_guide_quiz_attempts', [
            'patient_id' => $user->patient_id,
            'guide_type' => GuideType::PreOp->value,
            'total_score' => count($answers),
        ]);
    }

    public function test_post_operative_unlocks_after_pre_operative_quiz_submitted(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/post-operative')
            ->assertRedirect('/apps/surgicare/patient/understanding-check/pre-operative');

        $this->submitPreOperativeQuiz($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/post-operative')
            ->assertOk();
    }

    public function test_welcome_alert_dismissed_per_session(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $patient = Patient::query()->where('slug', 'portal-test-patient')->firstOrFail();

        $this->assertNull($patient->surgicare_portal_welcomed_at);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('surgicare-welcome-alert-config', false);

        $this->actingAs($patientUser)
            ->post('/apps/surgicare/patient/welcome')
            ->assertOk()
            ->assertJson(['ok' => true]);

        $patient->refresh();
        $this->assertNull($patient->surgicare_portal_welcomed_at);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertDontSee('surgicare-welcome-alert-config', false);

        session()->flush();

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('surgicare-welcome-alert-config', false);
    }

    public function test_dashboard_shows_operative_readiness_progress(): void
    {
        $patientUser = $this->createPortalPatientUser();

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('Ikuti langkah edukasi berikut sampai selesai.', false)
            ->assertSee('Checklist pra-op', false)
            ->assertSee('Mulai', false)
            ->assertSee('Checklist edukasi keluarga', false)
            ->assertDontSee('Langkah edukasi Anda', false)
            ->assertSee('No. RM', false);

        $this->completePreOperativeChecklist($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('Cek paham pra-op', false)
            ->assertSee('Lanjutkan', false)
            ->assertSee('Checklist edukasi keluarga', false);

        $this->submitPreOperativeQuiz($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('Checklist pasca-op', false)
            ->assertSee('Lanjutkan', false);

        $this->completePostOperativeChecklist($patientUser);
        $this->submitPostOperativeQuiz($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('Tinjau', false)
            ->assertDontSee('Lanjutkan', false);
    }

    public function test_journey_pages_use_progress_nav_and_family_page_has_no_nav(): void
    {
        $patientUser = $this->createPortalPatientUser();

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee('aria-label="Kembali ke beranda"', false)
            ->assertSee('Sebelum Operasi', false)
            ->assertSee(route('apps.surgicare.patient.index'), false)
            ->assertSee('surgicare-journey-progress-nav', false)
            ->assertSee('Pre checklist', false)
            ->assertSee(route('apps.surgicare.patient.pre-operative'), false)
            ->assertDontSee('surgicare-patient-pill-nav', false);

        $this->completePreOperativeChecklist($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee(route('apps.surgicare.patient.pre-operative'), false);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/family-support')
            ->assertOk()
            ->assertDontSee('surgicare-journey-progress-nav', false)
            ->assertDontSee('surgicare-patient-pill-nav', false);
    }

    public function test_journey_stepper_links_allow_review_navigation_chain(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);
        $this->submitPreOperativeQuiz($patientUser);
        $this->completePostOperativeChecklist($patientUser);
        $this->submitPostOperativeQuiz($patientUser);

        $preQuizUrl = route('apps.surgicare.patient.understanding-check.pre-operative');
        $postOpUrl = route('apps.surgicare.patient.post-operative');
        $postQuizUrl = route('apps.surgicare.patient.understanding-check.post-operative');

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee('surgicare-journey-progress-nav__item--complete', false)
            ->assertSee($preQuizUrl, false);

        $this->actingAs($patientUser)
            ->get($preQuizUrl)
            ->assertOk()
            ->assertSee($postOpUrl, false);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/post-operative')
            ->assertOk()
            ->assertSee($postQuizUrl, false);
    }

    public function test_understanding_check_post_tab_locked_until_pre_op_quiz_complete(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check/post-operative')
            ->assertRedirect('/apps/surgicare/patient/understanding-check/pre-operative')
            ->assertSessionHas('portal_access_denied');
    }

    public function test_dashboard_shows_post_operative_steps_locked_until_pre_op_quiz_complete(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient')
            ->assertOk()
            ->assertSee('Checklist pasca-op', false)
            ->assertSee('Cek paham pasca-op', false)
            ->assertDontSee('Langkah edukasi Anda', false);
    }

    public function test_legacy_indonesian_patient_guide_urls_redirect_to_english_paths(): void
    {
        $patient = $this->createPortalPatientUser();

        $this->actingAs($patient)
            ->get('/apps/surgicare/patient/sebelum-operasi')
            ->assertRedirect('/apps/surgicare/patient/pre-operative');
    }

    public function test_patient_dashboard_loads_with_legacy_portal_meta_dashboard_json(): void
    {
        $dashboard = GuideContent::query()
            ->where('guide_type', GuideType::PortalMeta)
            ->where('section_key', 'dashboard')
            ->firstOrFail();

        $content = $dashboard->content ?? [];
        $content['siap_check_cta'] = $content['understanding_check_cta'] ?? [
            'key' => 'understanding-check',
            'step' => 4,
            'title' => 'Cek Pemahaman',
            'description' => 'Test',
            'route' => 'apps.surgicare.patient.understanding-check',
            'summary_key' => 'siap_check_complete',
            'locked_until_summary_key' => null,
        ];
        unset($content['understanding_check_cta']);

        foreach ($content['menu_cards'] ?? [] as $index => $card) {
            $content['menu_cards'][$index]['key'] = match ($card['key'] ?? '') {
                'pre_op' => 'sebelum',
                'post_op' => 'setelah',
                'family' => 'keluarga',
                default => $card['key'],
            };

            if (($card['key'] ?? '') === 'post_op') {
                $content['menu_cards'][$index]['locked_until_summary_key'] = 'pre_op_complete';
            }
        }

        $dashboard->update(['content' => $content]);

        $patient = $this->createPortalPatientUser();

        $this->actingAs($patient)
            ->get('/apps/surgicare/patient')
            ->assertOk();
    }

    public function test_checklist_post_updates_monitoring_for_nurse(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $nurse = User::factory()->nurse()->create();

        $this->completePreOperativeChecklist($patientUser);

        $response = $this->actingAs($nurse)->get('/apps/surgicare/monitoring');
        $response->assertOk();
        $response->assertSee('Selesai', false);
    }

    public function test_family_checklist_and_question_notes_persist(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $patientId = $patientUser->patient_id;

        $this->actingAs($patientUser)
            ->postJson('/apps/surgicare/patient/family-question-notes', [
                'notes' => 'Kapan pasien boleh pulang?',
            ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'notes' => 'Kapan pasien boleh pulang?',
            ]);

        $this->assertDatabaseHas('patient_family_question_notes', [
            'patient_id' => $patientId,
            'notes' => 'Kapan pasien boleh pulang?',
        ]);

        foreach (GuideChecklistItem::query()->where('guide_type', GuideType::Family)->where('is_master', true)->pluck('item_key') as $itemId) {
            $this->actingAs($patientUser)
                ->postJson('/apps/surgicare/patient/checklist', [
                    'track' => 'family',
                    'item_id' => $itemId,
                    'checked' => true,
                ])
                ->assertOk();
        }

        $this->assertGreaterThan(
            0,
            PatientGuideChecklistAnswer::query()
                ->whereHas('guideLog', fn ($q) => $q->where('patient_id', $patientId)->where('guide_type', GuideType::Family))
                ->where('is_checked', true)
                ->count(),
        );
    }

    public function test_understanding_check_shows_persisted_result_after_revisit(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);
        $this->submitPreOperativeQuiz($patientUser);

        $quizRepository = app(PatientQuizRepository::class);
        $phase = UnderstandingCheckPhase::PreOperative;
        $total = count($quizRepository->questionsForPhase($phase));

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check/pre-operative')
            ->assertOk()
            ->assertDontSee('>Kembali ke beranda<', false)
            ->assertSee('Lanjut ke tahap selanjutnya', false)
            ->assertSee(route('apps.surgicare.patient.post-operative'), false)
            ->assertViewHas('phaseData', function (array $phaseData) use ($total): bool {
                $result = $phaseData['initial_result'] ?? null;

                return ($phaseData['next_step_url'] ?? '') === route('apps.surgicare.patient.post-operative')
                    && $result !== null
                    && $result['score'] === $total
                    && $result['total'] === $total
                    && $result['understanding_good'] === true;
            });
    }

    public function test_journey_stepper_links_active_step_from_completed_review_page(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);
        $this->submitPreOperativeQuiz($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee(route('apps.surgicare.patient.post-operative'), false)
            ->assertSee('surgicare-journey-progress-nav__item--active', false);
    }

    public function test_understanding_check_shows_post_op_questions_after_post_operative_checklist_complete(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);
        $this->submitPreOperativeQuiz($patientUser);
        $this->completePostOperativeChecklist($patientUser);

        $postPrompt = UnderstandingCheckContent::questionsForPhase(UnderstandingCheckPhase::PostOperative)[0]['prompt'];

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check/post-operative')
            ->assertOk()
            ->assertSee('Penting', false)
            ->assertDontSee('Sudah paham?', false)
            ->assertViewHas('phaseData', function (array $phaseData) use ($postPrompt): bool {
                return ($phaseData['can_take_quiz'] ?? false) === true
                    && collect($phaseData['questions'] ?? [])->contains('prompt', $postPrompt);
            });
    }

    public function test_pre_operative_checklist_without_finalize_does_not_unlock_understanding_check(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->checkAllMasterItems($patientUser, GuideType::PreOp, 'pre_op');

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check')
            ->assertRedirect('/apps/surgicare/patient/pre-operative')
            ->assertSessionHas('portal_access_denied');
    }

    public function test_pre_operative_education_exposes_finalize_control_when_master_items_checked_but_not_submitted(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->checkAllMasterItems($patientUser, GuideType::PreOp, 'pre_op');

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee('submitChecklist()', false)
            ->assertSee('finalizeUrl', false)
            ->assertSee('\u0022checklistLocked\u0022:false', false);
    }

    public function test_pre_operative_education_shows_continue_cta_after_finalize(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee('Lanjut ke Quiz pre-op', false)
            ->assertSee('\u0022checklistLocked\u0022:true', false);
    }

    public function test_finalize_pre_operative_checklist_unlocks_understanding_check(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->checkAllMasterItems($patientUser, GuideType::PreOp, 'pre_op');
        $this->finalizeChecklist($patientUser, 'pre_op');

        $firstPrompt = UnderstandingCheckContent::questionsForPhase(UnderstandingCheckPhase::PreOperative)[0]['prompt'];

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check')
            ->assertRedirect('/apps/surgicare/patient/understanding-check/pre-operative');

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check/pre-operative')
            ->assertOk()
            ->assertSee($firstPrompt, false);
    }

    public function test_locked_checklist_rejects_toggle_and_post_op_quiz_result_stays_visible(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);
        $this->submitPreOperativeQuiz($patientUser);
        $this->completePostOperativeChecklist($patientUser);
        $this->submitPostOperativeQuiz($patientUser);

        $itemKey = GuideChecklistItem::query()
            ->where('guide_type', GuideType::PostOp)
            ->where('is_master', true)
            ->value('item_key');

        $this->assertNotNull($itemKey);

        $this->actingAs($patientUser)
            ->postJson('/apps/surgicare/patient/checklist', [
                'track' => 'post_op',
                'item_id' => $itemKey,
                'checked' => false,
            ])
            ->assertUnprocessable();

        $quizRepository = app(PatientQuizRepository::class);
        $phase = UnderstandingCheckPhase::PostOperative;
        $total = count($quizRepository->questionsForPhase($phase));

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/understanding-check/post-operative')
            ->assertOk()
            ->assertSee('Selesai', false)
            ->assertDontSee('Lanjut ke tahap selanjutnya', false)
            ->assertViewHas('phaseData', function (array $phaseData) use ($total): bool {
                $result = $phaseData['initial_result'] ?? null;

                return ($phaseData['next_step_label'] ?? '') === 'Selesai'
                    && $result !== null
                    && $result['score'] === $total
                    && $result['total'] === $total
                    && $result['understanding_good'] === true;
            });
    }

    public function test_pre_operative_education_shows_disabled_checkboxes_after_finalize(): void
    {
        $patientUser = $this->createPortalPatientUser();
        $this->completePreOperativeChecklist($patientUser);

        $this->actingAs($patientUser)
            ->get('/apps/surgicare/patient/pre-operative')
            ->assertOk()
            ->assertSee(':disabled="locked || readOnly"', false);
    }

    public function test_pre_operative_finalize_succeeds_after_nurse_deactivates_master_item(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patientUser = $this->createPortalPatientUser();
        $adminRepository = app(PatientGuideContentAdminRepository::class);
        $catalog = $adminRepository->catalog(GuideType::PreOp);
        $payload = $this->buildGuideContentSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $deactivated = false;
        foreach ($payload['sections'] as &$section) {
            foreach ($section['checklist_items'] as &$item) {
                if (($item['is_master'] ?? true) && ($item['is_active'] ?? true)) {
                    $item['is_active'] = false;
                    $deactivated = true;
                    break 2;
                }
            }
        }
        unset($section, $item);

        $this->assertTrue($deactivated, 'Expected at least one active master checklist item in seed data.');

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $contentRepository = app(PatientGuideContentRepository::class);
        foreach ($contentRepository->masterChecklistItemKeys(GuideType::PreOp) as $itemKey) {
            $this->actingAs($patientUser)
                ->postJson('/apps/surgicare/patient/checklist', [
                    'track' => 'pre_op',
                    'item_id' => $itemKey,
                    'checked' => true,
                ])
                ->assertOk();
        }

        $this->actingAs($patientUser)
            ->postJson('/apps/surgicare/patient/checklist/finalize', [
                'track' => 'pre_op',
            ])
            ->assertOk()
            ->assertJsonPath('checklist_locked', true);
    }

    public function test_pre_operative_finalize_ignores_masters_in_unpublished_section(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patientUser = $this->createPortalPatientUser();
        $adminRepository = app(PatientGuideContentAdminRepository::class);
        $catalog = $adminRepository->catalog(GuideType::PreOp);
        $payload = $this->buildGuideContentSyncPayload(PatientGuideTrack::PreOp, $catalog);

        $unpublished = false;
        foreach ($payload['sections'] as &$section) {
            $hasMaster = collect($section['checklist_items'] ?? [])
                ->contains(fn (array $item): bool => ($item['is_master'] ?? true) && ($item['is_active'] ?? true));

            if ($hasMaster) {
                $section['is_published'] = false;
                $unpublished = true;
                break;
            }
        }
        unset($section);

        $this->assertTrue($unpublished, 'Expected a published section with an active master item.');

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $contentRepository = app(PatientGuideContentRepository::class);
        foreach ($contentRepository->masterChecklistItemKeys(GuideType::PreOp) as $itemKey) {
            $this->actingAs($patientUser)
                ->postJson('/apps/surgicare/patient/checklist', [
                    'track' => 'pre_op',
                    'item_id' => $itemKey,
                    'checked' => true,
                ])
                ->assertOk();
        }

        $this->actingAs($patientUser)
            ->postJson('/apps/surgicare/patient/checklist/finalize', [
                'track' => 'pre_op',
            ])
            ->assertOk()
            ->assertJsonPath('checklist_locked', true);
    }

    public function test_pre_operative_finalize_succeeds_when_no_required_master_items(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patientUser = $this->createPortalPatientUser();
        $adminRepository = app(PatientGuideContentAdminRepository::class);
        $catalog = $adminRepository->catalog(GuideType::PreOp);
        $payload = $this->buildGuideContentSyncPayload(PatientGuideTrack::PreOp, $catalog);

        foreach ($payload['sections'] as &$section) {
            foreach ($section['checklist_items'] as &$item) {
                $item['is_master'] = false;
            }
        }
        unset($section, $item);

        $this->actingAs($nurse)
            ->putJson(route('apps.surgicare.guide-content.update'), $payload)
            ->assertOk();

        $this->assertSame([], app(PatientGuideContentRepository::class)->masterChecklistItemKeys(GuideType::PreOp));

        $this->actingAs($patientUser)
            ->postJson('/apps/surgicare/patient/checklist/finalize', [
                'track' => 'pre_op',
            ])
            ->assertOk()
            ->assertJsonPath('checklist_locked', true);
    }

    private function createPortalPatientUser(): User
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create([
            'created_by' => $nurse->id,
            'slug' => 'portal-test-patient',
        ]);

        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
            $patient->guideLogs()->create([
                'guide_type' => $guideType->value,
                'checklist_status' => 'NOT_STARTED',
            ]);
        }

        return User::factory()->patient()->forPatient($patient)->create([
            'email' => 'pasien-portal@rumahsakit.com',
            'username' => 'pasienportal',
        ]);
    }

    private function completePreOperativeChecklist(User $user): void
    {
        $this->checkAllMasterItems($user, GuideType::PreOp, 'pre_op');
        $this->finalizeChecklist($user, 'pre_op');
    }

    private function completePostOperativeChecklist(User $user): void
    {
        $this->checkAllMasterItems($user, GuideType::PostOp, 'post_op');
        $this->finalizeChecklist($user, 'post_op');
    }

    private function checkAllMasterItems(User $user, GuideType $guideType, string $track): void
    {
        foreach (GuideChecklistItem::query()->where('guide_type', $guideType)->where('is_master', true)->pluck('item_key') as $itemId) {
            $this->actingAs($user)
                ->postJson('/apps/surgicare/patient/checklist', [
                    'track' => $track,
                    'item_id' => $itemId,
                    'checked' => true,
                ])
                ->assertOk();
        }
    }

    private function finalizeChecklist(User $user, string $track): void
    {
        $this->actingAs($user)
            ->postJson('/apps/surgicare/patient/checklist/finalize', [
                'track' => $track,
            ])
            ->assertOk()
            ->assertJson(['ok' => true, 'checklist_locked' => true]);
    }

    /**
     * @param  array<string, mixed>  $catalog
     * @return array<string, mixed>
     */
    private function buildGuideContentSyncPayload(PatientGuideTrack $track, array $catalog): array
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

    private function submitPostOperativeQuiz(User $user): void
    {
        $quizRepository = app(PatientQuizRepository::class);
        $phase = UnderstandingCheckPhase::PostOperative;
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
