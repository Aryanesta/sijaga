<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideQuizOption;
use App\Models\GuideQuizQuestion;
use App\Models\PatientGuideQuizAnswer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

final class PatientGuideQuizAdminRepository
{
    /**
     * Read-only quiz catalog for admin UI (includes inactive questions).
     *
     * @return array{
     *     questions: list<array{
     *         id: int,
     *         question_key: string,
     *         question_text: string,
     *         sort_order: int,
     *         is_active: bool,
     *         feedback_correct: string,
     *         feedback_incorrect: string,
     *         review_route: string,
     *         options: list<array{
     *             id: int,
     *             option_text: string,
     *             is_correct: bool,
     *             sort_order: int
     *         }>
     *     }>
     * }
     */
    public function catalog(GuideType $guideType, string $defaultReviewRoute): array
    {
        $questions = GuideQuizQuestion::query()
            ->where('guide_type', $guideType)
            ->with(['options' => static fn ($query) => $query->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        $assembled = [];

        foreach ($questions as $question) {
            $metadata = $question->metadata ?? [];

            $assembled[] = [
                'id' => $question->id,
                'question_key' => $question->question_key,
                'question_text' => $question->question_text,
                'sort_order' => (int) $question->sort_order,
                'is_active' => (bool) $question->is_active,
                'feedback_correct' => (string) ($metadata['feedback_correct'] ?? ''),
                'feedback_incorrect' => (string) ($metadata['feedback_incorrect'] ?? ''),
                'review_route' => (string) ($metadata['review_route'] ?? $defaultReviewRoute),
                'options' => $question->options
                    ->map(static fn (GuideQuizOption $option): array => [
                        'id' => $option->id,
                        'option_text' => $option->option_text,
                        'is_correct' => (bool) $option->is_correct,
                        'sort_order' => (int) $option->sort_order,
                    ])
                    ->values()
                    ->all(),
            ];
        }

        return [
            'questions' => $assembled,
        ];
    }

    /**
     * Sync quiz questions and options for a guide type.
     *
     * @param  list<array<string, mixed>>  $questionsPayload
     * @return array{catalog: array<string, mixed>, notices: list<string>}
     */
    public function sync(GuideType $guideType, array $questionsPayload): array
    {
        $defaultReviewRoute = $guideType === GuideType::PreOp
            ? 'apps.surgicare.patient.pre-operative'
            : 'apps.surgicare.patient.post-operative';

        /** @var list<string> $notices */
        $notices = [];

        DB::transaction(function () use ($guideType, $questionsPayload, &$notices): void {
            $this->normalizeQuestionsSortOrder($questionsPayload);
            $keptQuestionIds = [];

            foreach ($questionsPayload as $questionData) {
                $question = $this->upsertQuestion($guideType, $questionData);
                $keptQuestionIds[] = $question->id;
                $this->syncOptionsForQuestion($question, $questionData['options'] ?? [], $notices);
            }

            $this->removeMissingQuestions($guideType, $keptQuestionIds, $notices);
        });

        return [
            'catalog' => $this->catalog($guideType, $defaultReviewRoute),
            'notices' => $notices,
        ];
    }

    /**
     * @return array{catalog: array<string, mixed>, notices: list<string>}
     */
    public function resetToDefaults(GuideType $guideType, string $defaultReviewRoute): array
    {
        $phase = match ($guideType) {
            GuideType::PreOp => UnderstandingCheckPhase::PreOperative,
            GuideType::PostOp => UnderstandingCheckPhase::PostOperative,
            default => throw new InvalidArgumentException('Quiz reset is only supported for pre-op and post-op tracks.'),
        };

        $catalog = $this->catalog($guideType, $defaultReviewRoute);
        $questionsByKey = collect($catalog['questions'])->keyBy('question_key');
        $questionsPayload = [];

        foreach (UnderstandingCheckContent::questionsForPhase($phase) as $index => $question) {
            $existing = $questionsByKey->get($question['id']);
            $existingOptions = collect(is_array($existing) ? ($existing['options'] ?? []) : [])
                ->sortBy('sort_order')
                ->values();

            $optionsPayload = [];
            foreach ($question['options'] as $optionIndex => $optionText) {
                $existingOption = $existingOptions->get($optionIndex);

                $optionsPayload[] = [
                    'id' => is_array($existingOption) ? ($existingOption['id'] ?? null) : null,
                    'option_text' => $optionText,
                    'is_correct' => $optionText === $question['correct'],
                    'sort_order' => $optionIndex + 1,
                ];
            }

            $questionsPayload[] = [
                'id' => is_array($existing) ? ($existing['id'] ?? null) : null,
                'question_key' => $question['id'],
                'question_text' => $question['prompt'],
                'sort_order' => $index + 1,
                'is_active' => true,
                'feedback_correct' => $question['feedback_correct'],
                'feedback_incorrect' => $question['feedback_incorrect'],
                'review_route' => $question['review_route'],
                'options' => $optionsPayload,
            ];
        }

        return $this->sync($guideType, $questionsPayload);
    }

    /**
     * @param  list<array<string, mixed>>  $questionsPayload
     */
    private function normalizeQuestionsSortOrder(array &$questionsPayload): void
    {
        usort($questionsPayload, function (array $left, array $right): int {
            $orderCompare = ((int) ($left['sort_order'] ?? 0)) <=> ((int) ($right['sort_order'] ?? 0));
            if ($orderCompare !== 0) {
                return $orderCompare;
            }

            $leftId = $left['id'] ?? null;
            $rightId = $right['id'] ?? null;
            if ($leftId !== null && $rightId !== null) {
                return ((int) $leftId) <=> ((int) $rightId);
            }

            return strcmp((string) ($left['question_key'] ?? ''), (string) ($right['question_key'] ?? ''));
        });

        foreach ($questionsPayload as $index => &$question) {
            $question['sort_order'] = $index + 1;
        }
        unset($question);
    }

    /**
     * @param  array<string, mixed>  $questionData
     */
    private function upsertQuestion(GuideType $guideType, array $questionData): GuideQuizQuestion
    {
        $metadata = [
            'feedback_correct' => $questionData['feedback_correct'] ?? '',
            'feedback_incorrect' => $questionData['feedback_incorrect'] ?? '',
            'review_route' => $questionData['review_route'] ?? '',
        ];

        $attributes = [
            'question_text' => $questionData['question_text'],
            'sort_order' => (int) $questionData['sort_order'],
            'is_active' => (bool) ($questionData['is_active'] ?? true),
            'metadata' => $metadata,
        ];

        if (! empty($questionData['id'])) {
            $question = GuideQuizQuestion::query()
                ->where('guide_type', $guideType)
                ->whereKey($questionData['id'])
                ->firstOrFail();

            $question->update($attributes);

            return $question->fresh(['options']);
        }

        $questionKey = (string) $questionData['question_key'];
        if (str_starts_with($questionKey, 'draft_') || $questionKey === '') {
            $questionKey = 'q_'.Str::lower(Str::ulid());
        }

        return GuideQuizQuestion::query()->create([
            'guide_type' => $guideType,
            'question_key' => $questionKey,
            ...$attributes,
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $optionsPayload
     * @param  list<string>  $notices
     */
    private function syncOptionsForQuestion(
        GuideQuizQuestion $question,
        array $optionsPayload,
        array &$notices,
    ): void {
        $keptOptionIds = [];

        foreach ($optionsPayload as $optionData) {
            $option = $this->upsertOption($question, $optionData);
            $keptOptionIds[] = $option->id;
        }

        $existingOptions = $question->options()->get();

        foreach ($existingOptions as $existing) {
            if (in_array($existing->id, $keptOptionIds, true)) {
                continue;
            }

            $this->retireOrDeleteOption($existing, $notices);
        }
    }

    /**
     * @param  array<string, mixed>  $optionData
     */
    private function upsertOption(GuideQuizQuestion $question, array $optionData): GuideQuizOption
    {
        $attributes = [
            'option_text' => $optionData['option_text'],
            'is_correct' => (bool) $optionData['is_correct'],
            'sort_order' => (int) $optionData['sort_order'],
        ];

        if (! empty($optionData['id'])) {
            $option = GuideQuizOption::query()
                ->where('question_id', $question->id)
                ->whereKey($optionData['id'])
                ->firstOrFail();

            $option->update($attributes);

            return $option->fresh();
        }

        return GuideQuizOption::query()->create([
            'question_id' => $question->id,
            ...$attributes,
        ]);
    }

    /**
     * @param  list<int>  $keptQuestionIds
     * @param  list<string>  $notices
     */
    private function removeMissingQuestions(GuideType $guideType, array $keptQuestionIds, array &$notices): void
    {
        $orphans = GuideQuizQuestion::query()
            ->where('guide_type', $guideType)
            ->when($keptQuestionIds !== [], fn ($query) => $query->whereNotIn('id', $keptQuestionIds))
            ->get();

        foreach ($orphans as $question) {
            $this->retireOrDeleteQuestion($question, $notices);
        }
    }

    /**
     * @param  list<string>  $notices
     */
    private function retireOrDeleteQuestion(GuideQuizQuestion $question, array &$notices): void
    {
        if ($this->questionHasPatientAnswers($question)) {
            $question->update(['is_active' => false]);
            $notices[] = 'Pertanyaan "'.$this->questionPreview($question).'" tidak dihapus permanen karena sudah pernah dijawab pasien. Pertanyaan disembunyikan dari Cek Pemahaman; skor lama tetap tersimpan.';

            return;
        }

        $question->options()->delete();
        $question->delete();
    }

    /**
     * @param  list<string>  $notices
     */
    private function retireOrDeleteOption(GuideQuizOption $option, array &$notices): void
    {
        if (PatientGuideQuizAnswer::query()->where('selected_option_id', $option->id)->exists()) {
            throw ValidationException::withMessages([
                'questions' => ['Pilihan jawaban ini tidak bisa dihapus karena sudah pernah dipilih pasien. Edit teks opsi, atau nonaktifkan pertanyaan jika perlu mengganti struktur jawaban.'],
            ]);
        }

        $option->delete();
    }

    private function questionHasPatientAnswers(GuideQuizQuestion $question): bool
    {
        return PatientGuideQuizAnswer::query()
            ->where('question_id', $question->id)
            ->exists();
    }

    private function questionPreview(GuideQuizQuestion $question): string
    {
        $text = trim($question->question_text);

        if ($text === '') {
            return 'Pertanyaan';
        }

        return mb_strlen($text) > 60 ? mb_substr($text, 0, 60).'…' : $text;
    }
}
