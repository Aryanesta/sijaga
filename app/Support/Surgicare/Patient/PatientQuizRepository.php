<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\Angsmart\SurgicalPhase;
use App\Enums\Surgicare\GuideType;
use App\Models\GuideQuizOption;
use App\Models\GuideQuizQuestion;
use App\Models\Patient;
use App\Models\PatientGuideQuizAttempt;
use App\Support\Hospital\PatientPortalWriteAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class PatientQuizRepository
{
    public function __construct(
        private readonly PatientPortalMetaRepository $portalMeta,
    ) {}

    public function resolveEvaluationPhase(Patient $patient): UnderstandingCheckPhase
    {
        if ($this->hasSubmittedAttempt($patient, GuideType::PostOp)) {
            return UnderstandingCheckPhase::PostOperative;
        }

        if ($this->hasSubmittedAttempt($patient, GuideType::PreOp)) {
            $postLog = $patient->guideLogFor(GuideType::PostOp);

            if ($postLog->checklist_status === 'COMPLETED') {
                return UnderstandingCheckPhase::PostOperative;
            }
        }

        return UnderstandingCheckPhase::PreOperative;
    }

    public function resolveSurgicalPhase(Patient $patient): SurgicalPhase
    {
        $evaluationPhase = $this->resolveEvaluationPhase($patient);

        return $evaluationPhase === UnderstandingCheckPhase::PostOperative
            ? SurgicalPhase::PostOp
            : SurgicalPhase::PreOp;
    }

    public function hasSubmittedAttempt(Patient $patient, GuideType $guideType): bool
    {
        return $this->attemptsForPatient($patient)
            ->where('guide_type', $guideType)
            ->whereNotNull('submitted_at')
            ->exists();
    }

    public function phaseLabel(UnderstandingCheckPhase $phase): string
    {
        $meta = $this->portalMeta->section('understanding_check');

        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => $meta['phase_label_pre'],
            UnderstandingCheckPhase::PostOperative => $meta['phase_label_post'],
        };
    }

    public function disclaimer(): string
    {
        return $this->portalMeta->section('understanding_check')['disclaimer'];
    }

    public function intro(): string
    {
        return $this->portalMeta->section('understanding_check')['intro'];
    }

    public function metaLabelForPhase(UnderstandingCheckPhase $phase): string
    {
        $count = count($this->questionsForPhase($phase));

        return $count.' pertanyaan • ±'.max(1, (int) ceil($count * 0.5)).' menit';
    }

    public function primaryReviewRoute(UnderstandingCheckPhase $phase): string
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => 'apps.surgicare.patient.pre-operative',
            UnderstandingCheckPhase::PostOperative => 'apps.surgicare.patient.post-operative',
        };
    }

    public function nextJourneyStepUrlForQuizPhase(UnderstandingCheckPhase $phase): string
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => route('apps.surgicare.patient.post-operative'),
            UnderstandingCheckPhase::PostOperative => route('apps.surgicare.patient.index'),
        };
    }

    public function nextStepLabelForQuizPhase(UnderstandingCheckPhase $phase): string
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => 'Lanjut ke tahap selanjutnya',
            UnderstandingCheckPhase::PostOperative => 'Selesai',
        };
    }

    /**
     * @return list<array{label: string, complete: bool}>
     */
    public function studiedMaterialsForPhase(UnderstandingCheckPhase $phase, array $progress): array
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => [
                [
                    'label' => 'Sebelum Operasi',
                    'complete' => $progress['pre_op_completed_at'] !== null,
                ],
            ],
            UnderstandingCheckPhase::PostOperative => [
                [
                    'label' => 'Setelah Operasi',
                    'complete' => $progress['post_op_completed_at'] !== null,
                ],
            ],
        };
    }

    /**
     * @return list<array{
     *     id: string,
     *     prompt: string,
     *     options: list<string>,
     *     correct: string,
     *     feedback_correct: string,
     *     feedback_incorrect: string,
     *     review_route: string
     * }>
     */
    public function questionsForPhase(UnderstandingCheckPhase $phase): array
    {
        $guideType = $this->guideTypeForPhase($phase);
        $defaultReview = $this->primaryReviewRoute($phase);
        $meta = $this->portalMeta->section('understanding_check');

        $questions = GuideQuizQuestion::query()
            ->where('guide_type', $guideType)
            ->where('is_active', true)
            ->with('options')
            ->orderBy('sort_order')
            ->get();

        $assembled = [];

        foreach ($questions as $question) {
            $options = $question->options->sortBy('sort_order')->values();
            $correctOption = $options->firstWhere('is_correct', true);
            $questionMeta = $question->metadata ?? [];

            $assembled[] = [
                'id' => $question->question_key,
                'prompt' => $question->question_text,
                'options' => $options->pluck('option_text')->all(),
                'correct' => $correctOption?->option_text ?? '',
                'feedback_correct' => $questionMeta['feedback_correct'] ?? $meta['default_feedback_correct'],
                'feedback_incorrect' => $questionMeta['feedback_incorrect'] ?? $meta['default_feedback_incorrect'],
                'review_route' => $questionMeta['review_route'] ?? $defaultReview,
            ];
        }

        if ($assembled !== []) {
            return $assembled;
        }

        return $this->questionsFromStaticContent($phase, $defaultReview, $meta);
    }

    /**
     * @param  array<string, mixed>  $progress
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
     *     pre: array{
     *         phase: string,
     *         phase_label: string,
     *         meta_label: string,
     *         questions: list<array<string, mixed>>,
     *         initial_result: array<string, mixed>|null,
     *         studied_materials: list<array{label: string, complete: bool}>,
     *         primary_review_url: string,
     *         next_step_url: string,
     *         next_step_label: string,
     *         can_take_quiz: bool
     *     },
     *     post: array{
     *         phase: string,
     *         phase_label: string,
     *         meta_label: string,
     *         questions: list<array<string, mixed>>,
     *         initial_result: array<string, mixed>|null,
     *         studied_materials: list<array{label: string, complete: bool}>,
     *         primary_review_url: string,
     *         next_step_url: string,
     *         next_step_label: string,
     *         can_take_quiz: bool,
     *         locked: bool,
     *         lock_message: string
     *     }
     * }
     */
    public function understandingCheckTabs(Patient $patient, array $progress, array $summary, UnderstandingCheckPhase $evaluationPhase): array
    {
        $prePhase = UnderstandingCheckPhase::PreOperative;
        $postPhase = UnderstandingCheckPhase::PostOperative;

        return [
            'pre' => $this->understandingCheckForPhase($patient, $progress, $summary, $prePhase, $evaluationPhase),
            'post' => $this->understandingCheckForPhase($patient, $progress, $summary, $postPhase, $evaluationPhase),
        ];
    }

    /**
     * @param  array<string, mixed>  $progress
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
     *     phase: string,
     *     phase_label: string,
     *     meta_label: string,
     *     questions: list<array<string, mixed>>,
     *     initial_result: array<string, mixed>|null,
     *     studied_materials: list<array{label: string, complete: bool}>,
     *     primary_review_url: string,
     *     next_step_url: string,
     *     next_step_label: string,
     *     can_take_quiz: bool,
     *     locked: bool,
     *     lock_message: string
     * }
     */
    public function understandingCheckForPhase(
        Patient $patient,
        array $progress,
        array $summary,
        UnderstandingCheckPhase $pagePhase,
        ?UnderstandingCheckPhase $evaluationPhase = null,
    ): array {
        $evaluationPhase ??= $this->resolveEvaluationPhase($patient);

        $data = $this->understandingCheckTabForPhase(
            $patient,
            $progress,
            $pagePhase,
            $evaluationPhase === $pagePhase,
        );

        if ($pagePhase === UnderstandingCheckPhase::PostOperative) {
            $data['locked'] = ! $summary['pre_op_quiz_complete'];
            $data['lock_message'] = 'Selesaikan Cek Pemahaman tahap sebelum operasi terlebih dahulu.';
        } else {
            $data['locked'] = false;
            $data['lock_message'] = '';
        }

        if (! PatientPortalWriteAccess::canWrite($patient)) {
            $data['locked'] = true;
            $data['can_take_quiz'] = false;
            $data['lock_message'] = PatientPortalWriteAccess::readOnlyMessage();
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $progress
     * @return array{
     *     phase: string,
     *     phase_label: string,
     *     meta_label: string,
     *     questions: list<array<string, mixed>>,
     *     initial_result: array<string, mixed>|null,
     *     studied_materials: list<array{label: string, complete: bool}>,
     *     primary_review_url: string,
     *     next_step_url: string,
     *     next_step_label: string,
     *     can_take_quiz: bool
     * }
     */
    private function understandingCheckTabForPhase(
        Patient $patient,
        array $progress,
        UnderstandingCheckPhase $phase,
        bool $canTakeQuiz,
    ): array {
        $questions = $this->questionsForPhase($phase);
        $assembled = collect($questions)->map(function (array $question) {
            $question['review_url'] = route($question['review_route']);

            return $question;
        })->values()->all();

        return [
            'phase' => $phase->value,
            'phase_label' => $this->phaseLabel($phase),
            'meta_label' => $this->metaLabelForPhase($phase),
            'questions' => $assembled,
            'initial_result' => $this->latestSubmittedAttemptForPhase($patient, $phase),
            'studied_materials' => $this->studiedMaterialsForPhase($phase, $progress),
            'primary_review_url' => route($this->primaryReviewRoute($phase)),
            'next_step_url' => $this->nextJourneyStepUrlForQuizPhase($phase),
            'next_step_label' => $this->nextStepLabelForQuizPhase($phase),
            'can_take_quiz' => $canTakeQuiz && $this->latestSubmittedAttemptForPhase($patient, $phase) === null,
        ];
    }

    /**
     * @return array{
     *     score: int,
     *     total: int,
     *     understanding_good: bool,
     *     submitted_at: string
     * }|null
     */
    public function latestSubmittedAttemptForPhase(Patient $patient, UnderstandingCheckPhase $phase): ?array
    {
        $guideType = $this->guideTypeForPhase($phase);

        $attempt = $this->attemptsForPatient($patient)
            ->where('guide_type', $guideType)
            ->whereNotNull('submitted_at')
            ->latest('submitted_at')
            ->first();

        if ($attempt === null) {
            return null;
        }

        $max = $attempt->max_score ?? 0;
        $score = $attempt->total_score ?? 0;

        return [
            'score' => $score,
            'total' => $max,
            'understanding_good' => $max > 0 && $score === $max,
            'submitted_at' => $attempt->submitted_at?->toIso8601String() ?? '',
        ];
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return list<array{
     *     id: string,
     *     prompt: string,
     *     options: list<string>,
     *     correct: string,
     *     feedback_correct: string,
     *     feedback_incorrect: string,
     *     review_route: string
     * }>
     */
    private function questionsFromStaticContent(
        UnderstandingCheckPhase $phase,
        string $defaultReview,
        array $meta,
    ): array {
        $assembled = [];

        foreach (UnderstandingCheckContent::questionsForPhase($phase) as $question) {
            $assembled[] = [
                'id' => $question['id'],
                'prompt' => $question['prompt'],
                'options' => $question['options'],
                'correct' => $question['correct'],
                'feedback_correct' => $question['feedback_correct'] ?? $meta['default_feedback_correct'],
                'feedback_incorrect' => $question['feedback_incorrect'] ?? $meta['default_feedback_incorrect'],
                'review_route' => $question['review_route'] ?? $defaultReview,
            ];
        }

        return $assembled;
    }

    /**
     * @param  array<string, string>  $answers  question_key => option text
     */
    public function submitAttempt(Patient $patient, UnderstandingCheckPhase $phase, array $answers): PatientGuideQuizAttempt
    {
        $guideType = $this->guideTypeForPhase($phase);
        $questions = GuideQuizQuestion::query()
            ->where('guide_type', $guideType)
            ->where('is_active', true)
            ->with('options')
            ->orderBy('sort_order')
            ->get();

        return DB::transaction(function () use ($patient, $guideType, $questions, $answers): PatientGuideQuizAttempt {
            $score = 0;
            $max = $questions->count();

            $admissionId = $patient->activeAdmission?->id;

            $attempt = PatientGuideQuizAttempt::query()->create([
                'patient_id' => $patient->id,
                'patient_admission_id' => $admissionId,
                'guide_type' => $guideType,
                'patient_guide_log_id' => $patient->guideLogFor($guideType)->id,
                'total_score' => 0,
                'max_score' => $max,
                'submitted_at' => now(),
            ]);

            foreach ($questions as $question) {
                $givenText = $answers[$question->question_key] ?? '';
                $selected = $question->options->first(
                    static fn (GuideQuizOption $option): bool => $option->option_text === $givenText,
                );

                if ($selected === null) {
                    continue;
                }

                $isCorrect = $selected->is_correct;
                if ($isCorrect) {
                    $score++;
                }

                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'selected_option_id' => $selected->id,
                    'is_correct' => $isCorrect,
                ]);
            }

            $attempt->update(['total_score' => $score]);

            return $attempt->fresh(['answers']);
        });
    }

    /**
     * @return array{good: string, needs_review: string, closing: string, ask_nurse: string}
     */
    public function finalMessages(): array
    {
        return $this->finalMessagesForPhase(UnderstandingCheckPhase::PreOperative);
    }

    /**
     * @return array{good: string, needs_review: string, closing: string, ask_nurse: string}
     */
    public function finalMessagesForPhase(UnderstandingCheckPhase $phase): array
    {
        $meta = $this->portalMeta->section('understanding_check');
        $closingKey = $phase === UnderstandingCheckPhase::PreOperative
            ? 'final_closing_pre'
            : 'final_closing_post';

        return [
            'good' => $meta['final_good'],
            'needs_review' => $meta['final_needs_review'],
            'closing' => $meta[$closingKey] ?? UnderstandingCheckContent::finalClosingForPhase($phase),
            'ask_nurse' => $meta['final_ask_nurse'] ?? UnderstandingCheckContent::finalAskNurseReminder(),
        ];
    }

    private function guideTypeForPhase(UnderstandingCheckPhase $phase): GuideType
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => GuideType::PreOp,
            UnderstandingCheckPhase::PostOperative => GuideType::PostOp,
        };
    }

    /**
     * @return Builder<PatientGuideQuizAttempt>
     */
    private function attemptsForPatient(Patient $patient): Builder
    {
        $query = PatientGuideQuizAttempt::query()->where('patient_id', $patient->id);
        $admissionId = $patient->activeAdmission?->id;

        if ($admissionId !== null) {
            $query->where('patient_admission_id', $admissionId);
        }

        return $query;
    }
}
