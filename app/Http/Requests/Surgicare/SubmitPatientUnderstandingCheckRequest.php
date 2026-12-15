<?php

namespace App\Http\Requests\Surgicare;

use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use App\Support\Surgicare\Patient\PatientQuizRepository;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class SubmitPatientUnderstandingCheckRequest extends FormRequest
{
    public function authorize(): bool
    {
        $patient = PatientPortalIdentity::patientForUser();
        $summary = app(GuideProgressRepository::class)->completionSummary($patient);
        $phase = $this->resolvedPhase();

        if ($phase === null) {
            return false;
        }

        if (! $summary['pre_op_complete']) {
            return false;
        }

        if ($phase === UnderstandingCheckPhase::PreOperative) {
            return app(PatientQuizRepository::class)->latestSubmittedAttemptForPhase($patient, $phase) === null;
        }

        return $summary['pre_op_quiz_complete']
            && $summary['post_op_complete']
            && app(PatientQuizRepository::class)->latestSubmittedAttemptForPhase($patient, $phase) === null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'phase' => ['required', 'string', Rule::enum(UnderstandingCheckPhase::class)],
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $phase = $this->resolvedPhase();

            if ($phase === null) {
                $validator->errors()->add('phase', 'Fase evaluasi tidak valid.');

                return;
            }

            $patient = PatientPortalIdentity::patientForUser();
            $quizRepository = app(PatientQuizRepository::class);
            $validIds = array_column($quizRepository->questionsForPhase($phase), 'id');
            /** @var array<string, mixed> $answers */
            $answers = $this->input('answers', []);

            foreach (array_keys($answers) as $questionId) {
                if (! is_string($questionId) || ! in_array($questionId, $validIds, true)) {
                    $validator->errors()->add('answers', 'Jawaban tidak valid untuk fase evaluasi ini.');

                    return;
                }
            }
        });
    }

    public function phase(): UnderstandingCheckPhase
    {
        $phase = $this->resolvedPhase();

        if ($phase === null) {
            abort(422, 'Fase evaluasi tidak valid.');
        }

        return $phase;
    }

    /**
     * @return array<string, string>
     */
    public function answers(): array
    {
        /** @var array<string, string> $answers */
        $answers = $this->validated('answers');

        return $answers;
    }

    private function resolvedPhase(): ?UnderstandingCheckPhase
    {
        $raw = $this->input('phase');

        if (! is_string($raw)) {
            return null;
        }

        return UnderstandingCheckPhase::tryFrom($raw);
    }
}
