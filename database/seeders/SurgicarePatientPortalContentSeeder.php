<?php

namespace Database\Seeders;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideChecklistItem;
use App\Models\GuideContent;
use App\Models\GuideQuizOption;
use App\Models\GuideQuizQuestion;
use App\Support\Surgicare\Patient\FamilySupportGuideContent;
use App\Support\Surgicare\Patient\PatientDashboardContent;
use App\Support\Surgicare\Patient\PostOperativeGuideContent;
use App\Support\Surgicare\Patient\PreOperativeGuideContent;
use App\Support\Surgicare\Patient\UnderstandingCheckContent;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Illuminate\Database\Seeder;

class SurgicarePatientPortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedEducationGuide(GuideType::PreOp, PreOperativeGuideContent::page());
        $this->seedEducationGuide(GuideType::PostOp, PostOperativeGuideContent::page());
        $this->seedFamilyGuide(FamilySupportGuideContent::page());
        $this->seedDashboardMeta(PatientDashboardContent::page());
        $this->seedUnderstandingCheckMeta();
        $this->seedQuizQuestions();
    }

    /**
     * @param  array<string, mixed>  $page
     */
    private function seedEducationGuide(GuideType $guideType, array $page): void
    {
        $blocks = $page['blocks'];
        unset($page['blocks']);

        GuideContent::query()->create([
            'guide_type' => $guideType,
            'section_key' => '_page',
            'title' => $page['title'],
            'content' => $page,
            'sort_order' => 0,
            'is_published' => true,
        ]);

        $sort = 1;
        foreach ($blocks as $block) {
            $checklist = $block['checklist'] ?? [];
            $sectionKey = $block['key'];
            $payload = $block;
            unset($payload['key'], $payload['heading'], $payload['checklist']);

            GuideContent::query()->create([
                'guide_type' => $guideType,
                'section_key' => $sectionKey,
                'title' => $block['heading'],
                'content' => $payload,
                'sort_order' => $sort++,
                'is_published' => true,
            ]);

            $itemSort = 1;
            foreach ($checklist as $item) {
                GuideChecklistItem::query()->create([
                    'guide_type' => $guideType,
                    'item_key' => $item['id'],
                    'section_key' => $sectionKey,
                    'item_text' => $item['label'],
                    'sort_order' => $itemSort++,
                    'is_active' => true,
                    'is_master' => true,
                ]);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $page
     */
    private function seedFamilyGuide(array $page): void
    {
        $blocks = $page['blocks'];
        unset($page['blocks']);

        GuideContent::query()->create([
            'guide_type' => GuideType::Family,
            'section_key' => '_page',
            'title' => $page['title'],
            'content' => $page,
            'sort_order' => 0,
            'is_published' => true,
        ]);

        $sort = 1;
        foreach ($blocks as $block) {
            $checklist = $block['checklist'] ?? [];
            $sectionKey = $block['key'];
            $payload = $block;
            unset($payload['key'], $payload['heading'], $payload['checklist']);

            GuideContent::query()->create([
                'guide_type' => GuideType::Family,
                'section_key' => $sectionKey,
                'title' => $block['heading'],
                'content' => $payload,
                'sort_order' => $sort++,
                'is_published' => true,
            ]);

            $itemSort = 1;
            foreach ($checklist as $item) {
                GuideChecklistItem::query()->create([
                    'guide_type' => GuideType::Family,
                    'item_key' => $item['id'],
                    'section_key' => $sectionKey,
                    'item_text' => $item['label'],
                    'sort_order' => $itemSort++,
                    'is_active' => true,
                    'is_master' => true,
                ]);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $page
     */
    private function seedDashboardMeta(array $page): void
    {
        GuideContent::query()->create([
            'guide_type' => GuideType::PortalMeta,
            'section_key' => 'dashboard',
            'title' => $page['title'],
            'content' => $page,
            'sort_order' => 0,
            'is_published' => true,
        ]);
    }

    private function seedUnderstandingCheckMeta(): void
    {
        $final = UnderstandingCheckContent::finalMessages();

        GuideContent::query()->create([
            'guide_type' => GuideType::PortalMeta,
            'section_key' => 'understanding_check',
            'title' => 'Cek Pemahaman',
            'content' => [
                'intro' => UnderstandingCheckContent::intro(),
                'disclaimer' => UnderstandingCheckContent::disclaimer(),
                'phase_label_pre' => UnderstandingCheckContent::phaseLabel(UnderstandingCheckPhase::PreOperative),
                'phase_label_post' => UnderstandingCheckContent::phaseLabel(UnderstandingCheckPhase::PostOperative),
                'default_feedback_correct' => 'Benar!',
                'default_feedback_incorrect' => 'Mari pahami kembali.',
                'final_good' => $final['good'],
                'final_needs_review' => $final['needs_review'],
                'final_closing' => $final['closing'],
                'final_closing_pre' => UnderstandingCheckContent::finalClosingForPhase(UnderstandingCheckPhase::PreOperative),
                'final_closing_post' => UnderstandingCheckContent::finalClosingForPhase(UnderstandingCheckPhase::PostOperative),
                'final_ask_nurse' => UnderstandingCheckContent::finalAskNurseReminder(),
            ],
            'sort_order' => 1,
            'is_published' => true,
        ]);
    }

    private function seedQuizQuestions(): void
    {
        foreach ([UnderstandingCheckPhase::PreOperative, UnderstandingCheckPhase::PostOperative] as $phase) {
            $guideType = $phase === UnderstandingCheckPhase::PreOperative ? GuideType::PreOp : GuideType::PostOp;
            $sort = 1;

            foreach (UnderstandingCheckContent::questionsForPhase($phase) as $question) {
                $row = GuideQuizQuestion::query()->create([
                    'guide_type' => $guideType,
                    'question_key' => $question['id'],
                    'question_text' => $question['prompt'],
                    'metadata' => [
                        'feedback_correct' => $question['feedback_correct'],
                        'feedback_incorrect' => $question['feedback_incorrect'],
                        'review_route' => $question['review_route'],
                    ],
                    'sort_order' => $sort++,
                    'is_active' => true,
                ]);

                $optionSort = 1;
                foreach ($question['options'] as $optionText) {
                    GuideQuizOption::query()->create([
                        'question_id' => $row->id,
                        'option_text' => $optionText,
                        'is_correct' => $optionText === $question['correct'],
                        'sort_order' => $optionSort++,
                    ]);
                }
            }
        }
    }
}
