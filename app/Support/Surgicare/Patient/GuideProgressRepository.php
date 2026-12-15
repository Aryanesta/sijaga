<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientStatus;
use App\Enums\Surgicare\GuideType;
use App\Models\GuideChecklistItem;
use App\Models\Patient;
use App\Models\PatientFamilyQuestionNote;
use App\Models\PatientGuideChecklistAnswer;
use App\Models\PatientGuideLog;
use App\Models\PatientGuideQuizAnswer;
use App\Models\PatientGuideQuizAttempt;
use App\Support\Ansafe\AnsafePatientPresenter;
use App\Support\Integration\ActivePatientAdmissionResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

final class GuideProgressRepository
{
    public function __construct(
        private readonly PatientGuideContentRepository $guideContent,
        private readonly PatientQuizRepository $quizRepository,
    ) {}

    /**
     * @return array{
     *     checklists: array<string, array<string, bool>>,
     *     pre_op_completed_at: string|null,
     *     post_op_completed_at: string|null,
     *     family_completed_at: string|null,
     *     understanding_check_completed_at: string|null,
     *     understanding_check_answers: array<string, string>,
     *     understanding_check_score: int|null,
     *     understanding_check_phase: string|null,
     *     family_question_notes: string|null
     * }
     */
    public function get(Patient $patient): array
    {
        $this->ensureGuideLogs($patient);

        $preLog = $patient->guideLogFor(GuideType::PreOp);
        $postLog = $patient->guideLogFor(GuideType::PostOp);
        $familyLog = $patient->guideLogFor(GuideType::Family);

        $phase = $this->quizRepository->resolveEvaluationPhase($patient);
        $latestQuiz = $this->quizAttemptsForPatient($patient)
            ->where('guide_type', $phase === UnderstandingCheckPhase::PostOperative ? GuideType::PostOp : GuideType::PreOp)
            ->latest('submitted_at')
            ->first();

        $notes = $this->familyNotesForPatient($patient);

        return [
            'checklists' => [
                PatientGuideTrack::PreOp->value => $this->checklistMapForLog($preLog, GuideType::PreOp),
                PatientGuideTrack::PostOp->value => $this->checklistMapForLog($postLog, GuideType::PostOp),
                PatientGuideTrack::Family->value => $this->checklistMapForLog($familyLog, GuideType::Family),
            ],
            'pre_op_completed_at' => $preLog->checklist_completed_at?->toIso8601String(),
            'post_op_completed_at' => $postLog->checklist_completed_at?->toIso8601String(),
            'family_completed_at' => $familyLog->checklist_completed_at?->toIso8601String(),
            'understanding_check_completed_at' => $latestQuiz?->submitted_at?->toIso8601String(),
            'understanding_check_answers' => [],
            'understanding_check_score' => $latestQuiz?->total_score,
            'understanding_check_phase' => $phase->value,
            'family_question_notes' => $notes,
        ];
    }

    public function setChecklistItem(Patient $patient, PatientGuideTrack $track, string $itemKey, bool $checked): array
    {
        $guideType = $track->guideType();
        $log = $patient->guideLogFor($guideType);

        if ($log->checklist_status === 'COMPLETED') {
            throw new \InvalidArgumentException('Checklist untuk fase ini sudah tersimpan dan tidak dapat diubah.');
        }

        $item = GuideChecklistItem::query()
            ->where('guide_type', $guideType)
            ->where('item_key', $itemKey)
            ->where('is_active', true)
            ->firstOrFail();

        PatientGuideChecklistAnswer::query()->updateOrCreate(
            [
                'patient_guide_log_id' => $log->id,
                'checklist_item_id' => $item->id,
            ],
            [
                'is_checked' => $checked,
                'checked_at' => $checked ? now() : null,
            ],
        );

        $this->refreshLogCompletion($log, $guideType);

        return $this->get($patient);
    }

    public function finalizeChecklist(Patient $patient, PatientGuideTrack $track): array
    {
        $guideType = $track->guideType();
        $log = $patient->guideLogFor($guideType);

        if ($log->checklist_status === 'COMPLETED') {
            return $this->get($patient);
        }

        $masterKeys = $this->guideContent->masterChecklistItemKeys($guideType);

        if ($masterKeys !== []) {
            $checkedCount = PatientGuideChecklistAnswer::query()
                ->where('patient_guide_log_id', $log->id)
                ->where('is_checked', true)
                ->whereHas('checklistItem', static function ($query) use ($masterKeys, $guideType): void {
                    $query->where('guide_type', $guideType)
                        ->where('is_active', true)
                        ->whereIn('item_key', $masterKeys);
                })
                ->count();

            if ($checkedCount !== count($masterKeys)) {
                throw new \InvalidArgumentException('Centang semua poin checklist sebelum mengirim.');
            }
        }

        $log->checklist_status = 'COMPLETED';
        $log->checklist_completed_at = $log->checklist_completed_at ?? now();
        $log->save();

        return $this->get($patient);
    }

    public function saveFamilyQuestionNotes(Patient $patient, string $notes): array
    {
        $admission = app(ActivePatientAdmissionResolver::class)->resolveForPatient($patient);

        PatientFamilyQuestionNote::query()->updateOrCreate(
            ['patient_admission_id' => $admission->id],
            [
                'patient_id' => $patient->id,
                'notes' => $notes,
                'updated_at' => now(),
            ],
        );

        return $this->get($patient);
    }

    /**
     * @return array{
     *     pre_op_complete: bool,
     *     post_op_complete: bool,
     *     family_complete: bool,
     *     pre_op_quiz_complete: bool,
     *     post_op_quiz_complete: bool,
     *     understanding_check_complete: bool,
     *     understanding_check_good: bool
     * }
     */
    public function completionSummary(Patient $patient): array
    {
        $progress = $this->get($patient);
        $phase = UnderstandingCheckPhase::from($progress['understanding_check_phase'] ?? UnderstandingCheckPhase::PreOperative->value);
        $questions = $this->quizRepository->questionsForPhase($phase);
        $totalQuestions = count($questions);
        $score = $progress['understanding_check_score'] ?? 0;

        $preOpQuizComplete = $this->hasQuizAttempt($patient, GuideType::PreOp);
        $postOpQuizComplete = $this->hasQuizAttempt($patient, GuideType::PostOp);

        return [
            'pre_op_complete' => $progress['pre_op_completed_at'] !== null,
            'post_op_complete' => $progress['post_op_completed_at'] !== null,
            'family_complete' => $progress['family_completed_at'] !== null,
            'pre_op_quiz_complete' => $preOpQuizComplete,
            'post_op_quiz_complete' => $postOpQuizComplete,
            'understanding_check_complete' => $preOpQuizComplete && $postOpQuizComplete,
            'understanding_check_good' => $progress['understanding_check_completed_at'] !== null
                && $totalQuestions > 0
                && $score === $totalQuestions,
        ];
    }

    /**
     * @param  array{
     *     pre_op_complete: bool,
     *     post_op_complete: bool,
     *     family_complete: bool,
     *     pre_op_quiz_complete: bool,
     *     post_op_quiz_complete: bool,
     *     understanding_check_complete: bool,
     *     understanding_check_good: bool
     * }  $summary
     * @return array{
     *     phase: 'pre_op'|'post_op',
     *     progress: array{
     *         description: string,
     *         segments: list<array{
     *             key: string,
     *             label: string,
     *             description: string,
     *             complete: bool,
     *             locked: bool,
     *             status: 'complete'|'active'|'pending'|'locked',
     *             route: string
     *         }>,
     *         completed: int,
     *         total: int,
     *         percent: int,
     *         journey_cta: array{visible: bool, label: 'Mulai'|'Lanjutkan'|'Tinjau', route: string}
     *     },
     *     family_education: array{
     *         title: string,
     *         description: string,
     *         complete: bool,
     *         route: string,
     *         action_label: string
     *     }
     * }
     */
    /**
     * @param  array{
     *     pre_op_complete: bool,
     *     post_op_complete: bool,
     *     family_complete: bool,
     *     pre_op_quiz_complete: bool,
     *     post_op_quiz_complete: bool,
     *     understanding_check_complete: bool,
     *     understanding_check_good: bool
     * }  $summary
     * @return list<array{
     *     key: string,
     *     label: string,
     *     short_label: string,
     *     description: string,
     *     complete: bool,
     *     locked: bool,
     *     route: string,
     *     status: 'complete'|'active'|'pending'|'locked'
     * }>
     */
    public function journeyProgressSegments(array $summary): array
    {
        return $this->enrichReadinessSegmentStatuses($this->buildJourneySegmentDefinitions($summary));
    }

    /**
     * @param  array{
     *     pre_op_complete: bool,
     *     post_op_complete: bool,
     *     family_complete: bool,
     *     pre_op_quiz_complete: bool,
     *     post_op_quiz_complete: bool,
     *     understanding_check_complete: bool,
     *     understanding_check_good: bool
     * }  $summary
     * @return list<array{
     *     key: string,
     *     label: string,
     *     short_label: string,
     *     description: string,
     *     complete: bool,
     *     locked: bool,
     *     route: string,
     *     route_parameters: array{patient: string},
     *     status: 'complete'|'active'|'pending'|'locked'
     * }>
     */
    public function monitoringJourneyProgressSegments(Patient $patient, array $summary): array
    {
        $routeByKey = [
            'pre_checklist' => 'apps.surgicare.monitoring.pre-operative-checklist',
            'pre_quiz' => 'apps.surgicare.monitoring.understanding-check',
            'post_checklist' => 'apps.surgicare.monitoring.post-operative-checklist',
            'post_quiz' => 'apps.surgicare.monitoring.understanding-check',
        ];

        $shortLabelByKey = self::journeyStepperShortLabels();

        $definitions = array_map(
            function (array $segment) use ($patient, $routeByKey, $shortLabelByKey): array {
                $key = $segment['key'];

                $routeParameters = match ($key) {
                    'pre_quiz' => ['patient' => $patient->slug, 'tab' => 'pre'],
                    'post_quiz' => ['patient' => $patient->slug, 'tab' => 'post'],
                    default => ['patient' => $patient->slug],
                };

                return [
                    ...$segment,
                    'locked' => false,
                    'route' => $routeByKey[$key] ?? $segment['route'],
                    'route_parameters' => $routeParameters,
                    'short_label' => $shortLabelByKey[$key] ?? $segment['short_label'],
                ];
            },
            $this->buildJourneySegmentDefinitions($summary),
        );

        return $this->enrichReadinessSegmentStatuses($definitions);
    }

    public function monitoringJourneyCurrentStepKeyForChecklist(GuideType $guideType): ?string
    {
        return match ($guideType) {
            GuideType::PreOp => 'pre_checklist',
            GuideType::PostOp => 'post_checklist',
            GuideType::Family => null,
        };
    }

    public function monitoringJourneyCurrentStepKeyForQuiz(Patient $patient): ?string
    {
        return self::journeyCurrentStepKeyForActiveNav(
            'understanding-check',
            $this->quizRepository->resolveEvaluationPhase($patient),
        );
    }

    /**
     * @param  array{
     *     pre_op_complete: bool,
     *     post_op_complete: bool,
     *     family_complete: bool,
     *     pre_op_quiz_complete: bool,
     *     post_op_quiz_complete: bool,
     *     understanding_check_complete: bool,
     *     understanding_check_good: bool
     * }  $summary
     * @return array{
     *     progress: array{
     *         description: string,
     *         segments: list<array{
     *             key: string,
     *             label: string,
     *             short_label: string,
     *             description: string,
     *             complete: bool,
     *             locked: bool,
     *             status: 'complete'|'active'|'pending'|'locked',
     *             route: string
     *         }>,
     *         completed: int,
     *         total: int,
     *         percent: int,
     *         family_cta: array{visible: bool, label: 'Mulai'|'Lanjutkan'|'Tinjau', route: string}
     *     }
     * }
     */
    public function familyReadinessPresentation(Patient $patient, array $summary): array
    {
        $progress = $this->get($patient);
        $familyMap = $progress['checklists'][PatientGuideTrack::Family->value] ?? [];
        $masterKeys = $this->guideContent->masterChecklistItemKeys(GuideType::Family);
        $totalItems = count($masterKeys);
        $checkedItems = 0;

        foreach ($masterKeys as $key) {
            if (! empty($familyMap[$key])) {
                $checkedItems++;
            }
        }

        $percent = $totalItems > 0 ? (int) round(($checkedItems / $totalItems) * 100) : 0;
        $complete = $summary['family_complete'];

        $segments = $this->enrichReadinessSegmentStatuses([
            [
                'key' => 'family_checklist',
                'label' => 'Checklist edukasi keluarga',
                'short_label' => 'Keluarga',
                'description' => 'Bagaimana keluarga dapat membantu pasien?',
                'complete' => $complete,
                'locked' => false,
                'route' => 'apps.surgicare.patient.family-support',
            ],
        ]);

        $activeSegment = collect($segments)->first(
            static fn (array $segment): bool => $segment['status'] === 'active',
        );

        $familyComplete = $activeSegment === null && $complete;

        if ($activeSegment !== null) {
            $familyCta = [
                'visible' => true,
                'label' => $checkedItems === 0 ? 'Mulai' : 'Lanjutkan',
                'route' => 'apps.surgicare.patient.family-support',
            ];
        } elseif ($familyComplete) {
            $familyCta = [
                'visible' => true,
                'label' => 'Tinjau',
                'route' => 'apps.surgicare.patient.family-support',
            ];
        } else {
            $familyCta = [
                'visible' => false,
                'label' => 'Mulai',
                'route' => 'apps.surgicare.patient.family-support',
            ];
        }

        return [
            'progress' => [
                'description' => 'Lengkapi checklist edukasi keluarga untuk pendampingan pasien.',
                'segments' => $segments,
                'completed' => $complete ? 1 : 0,
                'total' => 1,
                'percent' => $complete ? 100 : $percent,
                'family_cta' => $familyCta,
            ],
        ];
    }

    public function operativeReadinessPresentation(Patient $patient, array $summary): array
    {
        $postOpLocked = ! $summary['pre_op_quiz_complete'];

        $segments = $this->journeyProgressSegments($summary);

        $completed = count(array_filter($segments, static fn (array $segment): bool => $segment['complete']));
        $total = count($segments);
        $percent = $total > 0 ? (int) round(($completed / $total) * 100) : 0;

        $activeSegment = collect($segments)->first(
            static fn (array $segment): bool => $segment['status'] === 'active',
        );

        $journeyComplete = $activeSegment === null && $completed === $total && $total > 0;

        if ($activeSegment !== null) {
            $journeyCta = [
                'visible' => true,
                'label' => $completed === 0 ? 'Mulai' : 'Lanjutkan',
                'route' => $activeSegment['route'],
            ];
        } elseif ($journeyComplete) {
            $journeyCta = [
                'visible' => true,
                'label' => 'Tinjau',
                'route' => 'apps.surgicare.patient.pre-operative',
            ];
        } else {
            $journeyCta = [
                'visible' => false,
                'label' => 'Mulai',
                'route' => 'apps.surgicare.patient.pre-operative',
            ];
        }

        return [
            'phase' => $postOpLocked ? 'pre_op' : 'post_op',
            'progress' => [
                'description' => 'Ikuti langkah edukasi berikut sampai selesai.',
                'segments' => $segments,
                'completed' => $completed,
                'total' => $total,
                'percent' => $percent,
                'journey_cta' => $journeyCta,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function journeyStepperShortLabels(): array
    {
        return [
            'pre_checklist' => 'Checklist pre-operasi',
            'pre_quiz' => 'Quiz pre-operasi',
            'post_checklist' => 'Checklist post-operasi',
            'post_quiz' => 'Quiz post-operasi',
        ];
    }

    public static function journeyCurrentStepKeyForActiveNav(?string $activeNav, UnderstandingCheckPhase $evaluationPhase): ?string
    {
        return match ($activeNav) {
            'pre_op' => 'pre_checklist',
            'post_op' => 'post_checklist',
            'understanding-check' => $evaluationPhase === UnderstandingCheckPhase::PostOperative
                ? 'post_quiz'
                : 'pre_quiz',
            default => null,
        };
    }

    public static function journeyCurrentStepKeyForQuizTab(string $tab): string
    {
        return $tab === 'post' ? 'post_quiz' : 'pre_quiz';
    }

    public static function journeyStepKeyForPhase(UnderstandingCheckPhase $phase): string
    {
        return $phase === UnderstandingCheckPhase::PostOperative ? 'post_quiz' : 'pre_quiz';
    }

    public static function portalQuizPageTitleForJourneyKey(string $journeyStepKey): string
    {
        return $journeyStepKey === 'post_quiz' ? 'Quiz post-op' : 'Quiz pre-op';
    }

    public static function portalQuizPageTitle(string $tab): string
    {
        return $tab === 'post' ? 'Quiz post-op' : 'Quiz pre-op';
    }

    /**
     * @param  array{
     *     pre_op_complete: bool,
     *     post_op_complete: bool,
     *     family_complete: bool,
     *     pre_op_quiz_complete: bool,
     *     post_op_quiz_complete: bool,
     *     understanding_check_complete: bool,
     *     understanding_check_good: bool
     * }  $summary
     * @return list<array{key: string, label: string, short_label: string, description: string, complete: bool, locked: bool, route: string}>
     */
    private function buildJourneySegmentDefinitions(array $summary): array
    {
        $postOpLocked = ! $summary['pre_op_quiz_complete'];

        return [
            [
                'key' => 'pre_checklist',
                'label' => 'Checklist pra-op',
                'short_label' => 'Pre checklist',
                'description' => 'Baca materi edukasi dan centang semua poin pemahaman.',
                'complete' => $summary['pre_op_complete'],
                'locked' => false,
                'route' => 'apps.surgicare.patient.pre-operative',
            ],
            [
                'key' => 'pre_quiz',
                'label' => 'Cek paham pra-op',
                'short_label' => 'Quiz pre-op',
                'description' => 'Jawab pertanyaan singkat untuk memastikan Anda paham materi pra-operasi.',
                'complete' => $summary['pre_op_quiz_complete'],
                'locked' => false,
                'route' => 'apps.surgicare.patient.understanding-check.pre-operative',
            ],
            [
                'key' => 'post_checklist',
                'label' => 'Checklist pasca-op',
                'short_label' => 'Post checklist',
                'description' => 'Pelajari panduan pemulihan dan centang checklist pemahaman.',
                'complete' => $summary['post_op_complete'],
                'locked' => $postOpLocked,
                'route' => 'apps.surgicare.patient.post-operative',
            ],
            [
                'key' => 'post_quiz',
                'label' => 'Cek paham pasca-op',
                'short_label' => 'Quiz post-op',
                'description' => 'Jawab pertanyaan singkat tentang materi setelah operasi.',
                'complete' => $summary['post_op_quiz_complete'],
                'locked' => $postOpLocked,
                'route' => 'apps.surgicare.patient.understanding-check.post-operative',
            ],
        ];
    }

    public function countPreOpGuideComplete(): int
    {
        return PatientGuideLog::query()
            ->where('guide_type', GuideType::PreOp)
            ->where('checklist_status', 'COMPLETED')
            ->count();
    }

    /**
     * @return list<array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     pre_op_status: string,
     *     pre_op_at: string|null,
     *     post_op_status: string,
     *     post_op_at: string|null,
     *     family_status: string,
     *     family_at: string|null,
     *     pre_op_quiz_status: string,
     *     pre_op_quiz_at: string|null,
     *     pre_op_quiz_score: string|null,
     *     post_op_quiz_status: string,
     *     post_op_quiz_at: string|null,
     *     post_op_quiz_score: string|null
     * }>
     */
    public function monitoringRows(): array
    {
        $patients = Patient::query()
            ->with(['guideLogs', 'activeAdmission'])
            ->where('status', PatientStatus::InPatient)
            ->whereHas(
                'admissions',
                fn ($query) => $query->where('status', PatientAdmissionStatus::Active),
            )
            ->orderBy('name')
            ->get();

        $latestQuizAttempts = $this->latestSubmittedQuizAttemptsForPatients($patients->pluck('id')->all());

        $rows = [];

        foreach ($patients as $patient) {
            $admissionId = $patient->activeAdmission?->id;
            $preLog = $this->guideLogForAdmission($patient, GuideType::PreOp, $admissionId);
            $postLog = $this->guideLogForAdmission($patient, GuideType::PostOp, $admissionId);
            $familyLog = $this->guideLogForAdmission($patient, GuideType::Family, $admissionId);

            $preQuiz = $latestQuizAttempts[$patient->id][GuideType::PreOp->value] ?? null;
            $postQuiz = $latestQuizAttempts[$patient->id][GuideType::PostOp->value] ?? null;

            $roomBed = $patient->portalRoomBed();

            $rows[] = [
                'slug' => $patient->slug,
                'name' => $patient->name,
                'medical_record' => $patient->medical_record_no,
                'room' => $roomBed['room'],
                'bed' => $roomBed['bed'],
                'room_bed' => AnsafePatientPresenter::formatRoomBedDisplay($roomBed['room'], $roomBed['bed']),
                'pre_op_status' => $this->checklistCompletedLabel($preLog),
                'pre_op_at' => $this->formatTimestamp($preLog?->checklist_completed_at?->toIso8601String()),
                'post_op_status' => $this->checklistCompletedLabel($postLog),
                'post_op_at' => $this->formatTimestamp($postLog?->checklist_completed_at?->toIso8601String()),
                'family_status' => $this->checklistCompletedLabel($familyLog),
                'family_at' => $this->formatTimestamp($familyLog?->checklist_completed_at?->toIso8601String()),
                'pre_op_quiz_status' => $preQuiz !== null ? 'Selesai' : 'Belum',
                'pre_op_quiz_at' => $this->formatTimestamp($preQuiz?->submitted_at?->toIso8601String()),
                'pre_op_quiz_score' => $this->formatQuizScore($preQuiz),
                'post_op_quiz_status' => $postQuiz !== null ? 'Selesai' : 'Belum',
                'post_op_quiz_at' => $this->formatTimestamp($postQuiz?->submitted_at?->toIso8601String()),
                'post_op_quiz_score' => $this->formatQuizScore($postQuiz),
            ];
        }

        return $rows;
    }

    /**
     * @return array{
     *     patient: array<string, mixed>,
     *     track_label: string,
     *     page_title: string,
     *     completed_at: string|null,
     *     master_checked: int,
     *     master_total: int,
     *     blocks: list<array{
     *         key: string,
     *         heading: string,
     *         has_checklist: bool,
     *         checked_count: int,
     *         total_count: int,
     *         items: list<array{label: string, checked: bool}>
     *     }>
     * }
     */
    public function checklistMonitoringDetail(Patient $patient, GuideType $guideType): array
    {
        $track = $this->trackForGuideType($guideType);
        $progress = $this->get($patient);
        $checklistMap = $progress['checklists'][$track->value] ?? [];
        $page = $this->guideContent->educationPage($guideType);
        $log = $patient->guideLogFor($guideType);

        $masterKeys = $this->guideContent->masterChecklistItemKeys($guideType);
        $masterChecked = 0;
        foreach ($masterKeys as $key) {
            if (($checklistMap[$key] ?? false) === true) {
                $masterChecked++;
            }
        }

        $blocks = [];

        foreach ($page['blocks'] as $block) {
            $items = [];
            $checkedCount = 0;

            foreach ($block['checklist'] as $item) {
                $checked = ($checklistMap[$item['id']] ?? false) === true;
                if ($checked) {
                    $checkedCount++;
                }
                $items[] = [
                    'label' => $item['label'],
                    'checked' => $checked,
                ];
            }

            $totalCount = count($items);

            $blocks[] = [
                'key' => $block['key'],
                'heading' => $block['heading'],
                'has_checklist' => $totalCount > 0,
                'checked_count' => $checkedCount,
                'total_count' => $totalCount,
                'items' => $items,
            ];
        }

        $summary = $this->completionSummary($patient);

        return [
            'patient' => $patient->toPortalContext(),
            'track_label' => $track->label(),
            'page_title' => (string) $page['title'],
            'completed_at' => $this->formatTimestamp($log->checklist_completed_at?->toIso8601String()),
            'master_checked' => $masterChecked,
            'master_total' => count($masterKeys),
            'blocks' => $blocks,
            'journey_segments' => $this->monitoringJourneyProgressSegments($patient, $summary),
            'journey_current_step_key' => $this->monitoringJourneyCurrentStepKeyForChecklist($guideType),
        ];
    }

    /**
     * @return array{
     *     patient: array<string, mixed>,
     *     phases: array<string, array{
     *         label: string,
     *         completed: bool,
     *         submitted_at: string|null,
     *         score: int|null,
     *         max_score: int|null,
     *         score_label: string|null,
     *         answers: list<array{
     *             prompt: string,
     *             given_answer: string,
     *             correct_answer: string|null,
     *             is_correct: bool
     *         }>
     *     }>
     * }
     */
    public function quizMonitoringDetail(Patient $patient, string $quizTab = 'pre'): array
    {
        $summary = $this->completionSummary($patient);
        $quizTab = $quizTab === 'post' ? 'post' : 'pre';

        return [
            'patient' => $patient->toPortalContext(),
            'phases' => [
                UnderstandingCheckPhase::PreOperative->value => $this->quizPhaseDetail(
                    $patient,
                    UnderstandingCheckPhase::PreOperative,
                    'Quiz Pra-Operasi',
                ),
                UnderstandingCheckPhase::PostOperative->value => $this->quizPhaseDetail(
                    $patient,
                    UnderstandingCheckPhase::PostOperative,
                    'Quiz Pasca-Operasi',
                ),
            ],
            'quiz_tab' => $quizTab,
            'page_title' => $quizTab === 'post' ? 'Quiz post-op' : 'Quiz pre-op',
            'journey_segments' => $this->monitoringJourneyProgressSegments($patient, $summary),
            'journey_current_step_key' => $quizTab === 'post' ? 'post_quiz' : 'pre_quiz',
        ];
    }

    public function guideStatusLabel(Patient $patient): string
    {
        $summary = $this->completionSummary($patient);

        if ($summary['pre_op_complete'] && $summary['post_op_complete']) {
            return 'Pre & Post selesai';
        }

        if ($summary['pre_op_complete']) {
            return 'Pre-Op selesai';
        }

        if ($summary['post_op_complete']) {
            return 'Post-Op selesai';
        }

        return 'Belum selesai';
    }

    public function guideStatusTone(Patient $patient): string
    {
        $summary = $this->completionSummary($patient);

        if ($summary['pre_op_complete'] || $summary['post_op_complete']) {
            return 'success';
        }

        return 'warning';
    }

    public function warningLevel(Patient $patient): ?string
    {
        $preLog = $patient->guideLogFor(GuideType::PreOp);

        if ($preLog?->checklist_status === 'COMPLETED') {
            return null;
        }

        return 'warning';
    }

    private function ensureGuideLogs(Patient $patient): void
    {
        foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $type) {
            $patient->guideLogFor($type);
        }
    }

    private function hasQuizAttempt(Patient $patient, GuideType $guideType): bool
    {
        return $this->quizAttemptsForPatient($patient)
            ->where('guide_type', $guideType)
            ->whereNotNull('submitted_at')
            ->exists();
    }

    /**
     * @param  list<int>  $patientIds
     * @return array<int, array<string, PatientGuideQuizAttempt>>
     */
    private function latestSubmittedQuizAttemptsForPatients(array $patientIds): array
    {
        if ($patientIds === []) {
            return [];
        }

        $attempts = PatientGuideQuizAttempt::query()
            ->whereIn('patient_id', $patientIds)
            ->whereNotNull('submitted_at')
            ->whereIn('patient_admission_id', function ($query) use ($patientIds): void {
                $query->select('id')
                    ->from('patient_admissions')
                    ->whereIn('patient_id', $patientIds)
                    ->where('status', PatientAdmissionStatus::Active);
            })
            ->orderByDesc('submitted_at')
            ->get();

        $indexed = [];

        foreach ($attempts as $attempt) {
            $patientId = $attempt->patient_id;
            $guideKey = $attempt->guide_type->value;

            if (! isset($indexed[$patientId][$guideKey])) {
                $indexed[$patientId][$guideKey] = $attempt;
            }
        }

        return $indexed;
    }

    private function checklistCompletedLabel(?PatientGuideLog $log): string
    {
        return $log?->checklist_status === 'COMPLETED' ? 'Selesai' : 'Belum';
    }

    private function formatQuizScore(?PatientGuideQuizAttempt $attempt): ?string
    {
        if ($attempt === null) {
            return null;
        }

        $max = $attempt->max_score ?? 0;

        if ($max === 0) {
            return null;
        }

        return ($attempt->total_score ?? 0).'/'.$max;
    }

    private function trackForGuideType(GuideType $guideType): PatientGuideTrack
    {
        return match ($guideType) {
            GuideType::PreOp => PatientGuideTrack::PreOp,
            GuideType::PostOp => PatientGuideTrack::PostOp,
            GuideType::Family => PatientGuideTrack::Family,
        };
    }

    /**
     * @return array{
     *     label: string,
     *     completed: bool,
     *     submitted_at: string|null,
     *     score: int|null,
     *     max_score: int|null,
     *     score_label: string|null,
     *     answers: list<array{
     *         prompt: string,
     *         given_answer: string,
     *         correct_answer: string|null,
     *         is_correct: bool
     *     }>
     * }
     */
    private function quizPhaseDetail(Patient $patient, UnderstandingCheckPhase $phase, string $label): array
    {
        $guideType = match ($phase) {
            UnderstandingCheckPhase::PreOperative => GuideType::PreOp,
            UnderstandingCheckPhase::PostOperative => GuideType::PostOp,
        };

        $attempt = $this->quizAttemptsForPatient($patient)
            ->where('guide_type', $guideType)
            ->whereNotNull('submitted_at')
            ->with([
                'answers.question.options',
                'answers.selectedOption',
            ])
            ->latest('submitted_at')
            ->first();

        if ($attempt === null) {
            return [
                'label' => $label,
                'completed' => false,
                'submitted_at' => null,
                'score' => null,
                'max_score' => null,
                'score_label' => null,
                'answers' => [],
            ];
        }

        $answerRows = [];

        foreach ($attempt->answers->sortBy(fn (PatientGuideQuizAnswer $answer) => $answer->question?->sort_order ?? 0) as $answer) {
            $question = $answer->question;
            $correctOption = $question?->options->firstWhere('is_correct', true);

            $answerRows[] = [
                'prompt' => $question?->question_text ?? '—',
                'given_answer' => $answer->selectedOption?->option_text ?? '—',
                'correct_answer' => $answer->is_correct ? null : ($correctOption?->option_text),
                'is_correct' => (bool) $answer->is_correct,
            ];
        }

        $maxScore = $attempt->max_score ?? 0;
        $totalScore = $attempt->total_score ?? 0;

        return [
            'label' => $label,
            'completed' => true,
            'submitted_at' => $this->formatTimestamp($attempt->submitted_at?->toIso8601String()),
            'score' => $totalScore,
            'max_score' => $maxScore,
            'score_label' => $maxScore > 0 ? $totalScore.'/'.$maxScore : null,
            'answers' => $answerRows,
        ];
    }

    /**
     * @return array<string, bool>
     */
    private function checklistMapForLog(PatientGuideLog $log, GuideType $guideType): array
    {
        $keys = $this->guideContent->allChecklistItemKeys($guideType);
        $checkedKeys = PatientGuideChecklistAnswer::query()
            ->where('patient_guide_log_id', $log->id)
            ->where('is_checked', true)
            ->whereHas('checklistItem', static fn ($query) => $query->where('guide_type', $guideType))
            ->with('checklistItem:id,item_key')
            ->get()
            ->pluck('checklistItem.item_key')
            ->filter()
            ->all();

        $map = [];
        foreach ($keys as $key) {
            $map[$key] = in_array($key, $checkedKeys, true);
        }

        return $map;
    }

    private function refreshLogCompletion(PatientGuideLog $log, GuideType $guideType): void
    {
        if ($log->checklist_status === 'COMPLETED') {
            return;
        }

        $masterKeys = $this->guideContent->masterChecklistItemKeys($guideType);

        if ($masterKeys === []) {
            return;
        }

        $checkedCount = PatientGuideChecklistAnswer::query()
            ->where('patient_guide_log_id', $log->id)
            ->where('is_checked', true)
            ->whereHas('checklistItem', static function ($query) use ($masterKeys, $guideType): void {
                $query->where('guide_type', $guideType)
                    ->where('is_active', true)
                    ->whereIn('item_key', $masterKeys);
            })
            ->count();

        $log->checklist_status = $checkedCount > 0 ? 'IN_PROGRESS' : 'NOT_STARTED';
        $log->save();
    }

    private function formatTimestamp(?string $iso): ?string
    {
        if ($iso === null) {
            return null;
        }

        return Carbon::parse($iso)->timezone(config('app.timezone'))->format('d M Y H:i');
    }

    /**
     * @param  list<array{key: string, label: string, description: string, complete: bool, locked: bool, route: string}>  $segments
     * @return list<array{key: string, label: string, description: string, complete: bool, locked: bool, route: string, status: 'complete'|'active'|'pending'|'locked'}>
     */
    private function enrichReadinessSegmentStatuses(array $segments): array
    {
        $activeAssigned = false;
        $enriched = [];

        foreach ($segments as $segment) {
            if ($segment['complete']) {
                $status = 'complete';
            } elseif ($segment['locked']) {
                $status = 'locked';
            } elseif (! $activeAssigned) {
                $status = 'active';
                $activeAssigned = true;
            } else {
                $status = 'pending';
            }

            $enriched[] = [
                ...$segment,
                'status' => $status,
            ];
        }

        return $enriched;
    }

    private function familyNotesForPatient(Patient $patient): ?string
    {
        $admissionId = $patient->activeAdmission?->id;

        if ($admissionId === null) {
            return PatientFamilyQuestionNote::query()
                ->where('patient_id', $patient->id)
                ->value('notes');
        }

        return PatientFamilyQuestionNote::query()
            ->where('patient_admission_id', $admissionId)
            ->value('notes');
    }

    /**
     * @return Builder<PatientGuideQuizAttempt>
     */
    private function quizAttemptsForPatient(Patient $patient): Builder
    {
        $query = PatientGuideQuizAttempt::query()->where('patient_id', $patient->id);
        $admissionId = $patient->activeAdmission?->id;

        if ($admissionId !== null) {
            $query->where('patient_admission_id', $admissionId);
        }

        return $query;
    }

    private function guideLogForAdmission(Patient $patient, GuideType $guideType, ?int $admissionId): ?PatientGuideLog
    {
        if ($admissionId === null) {
            return $patient->guideLogs->firstWhere('guide_type', $guideType);
        }

        return $patient->guideLogs
            ->first(fn (PatientGuideLog $log): bool => $log->guide_type === $guideType
                && $log->patient_admission_id === $admissionId);
    }
}
