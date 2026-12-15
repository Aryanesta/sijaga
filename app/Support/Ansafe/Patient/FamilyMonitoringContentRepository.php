<?php

namespace App\Support\Ansafe\Patient;

use App\Models\AnsafeFamilyMonitoringChecklistItem;
use App\Models\AnsafeFamilyMonitoringSection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class FamilyMonitoringContentRepository
{
    /**
     * Assemble the published family monitoring page for the patient portal.
     *
     * @return array<string, mixed>
     *
     * @throws ModelNotFoundException when page metadata is missing or unpublished
     */
    public function publishedPage(): array
    {
        $pageRow = AnsafeFamilyMonitoringSection::query()
            ->where('section_key', '_page')
            ->where('is_published', true)
            ->firstOrFail();

        $sections = AnsafeFamilyMonitoringSection::query()
            ->where('section_key', '!=', '_page')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        $checklistBySection = AnsafeFamilyMonitoringChecklistItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_key');

        $blocks = [];

        foreach ($sections as $section) {
            $sectionKey = (string) $section->section_key;
            $payload = $section->content ?? [];
            $items = $checklistBySection->get($sectionKey, collect());

            $blocks[] = array_merge(
                [
                    'key' => $sectionKey,
                    'heading' => $section->title,
                    'why_important' => $payload['why_important'] ?? '',
                    'topics' => $payload['topics'] ?? [],
                ],
                ! empty($payload['family_notes'] ?? []) ? ['family_notes' => $payload['family_notes']] : [],
                [
                    'checklist' => $items
                        ->map(static fn (AnsafeFamilyMonitoringChecklistItem $item): array => [
                            'id' => $item->item_key,
                            'label' => $item->item_text,
                        ])
                        ->values()
                        ->all(),
                ],
            );
        }

        $pagePayload = $pageRow->content ?? [];
        $defaults = FamilyMonitoringGuideContent::page();

        return array_merge(
            [
                'title' => $pageRow->title,
                'intro' => $pagePayload['intro'] ?? '',
                'disclaimer' => $pagePayload['disclaimer'] ?? '',
                'feedback_partial' => $pagePayload['feedback_partial'] ?? $defaults['feedback_partial'],
                'feedback_complete' => $pagePayload['feedback_complete'] ?? $defaults['feedback_complete'],
                'intro_why' => $pagePayload['intro_why'] ?? ['body' => '', 'main_steps' => []],
                'when_to_call_nurse' => $pagePayload['when_to_call_nurse'] ?? ['points' => [], 'fall_paragraph' => '', 'principle' => ''],
                'summary_checklist' => $pagePayload['summary_checklist'] ?? [],
            ],
            ['blocks' => $blocks],
        );
    }

    /**
     * @return list<string>
     */
    public function allActiveItemKeys(): array
    {
        $publishedSectionKeys = $this->publishedSectionKeys();

        if ($publishedSectionKeys === []) {
            return [];
        }

        return AnsafeFamilyMonitoringChecklistItem::query()
            ->whereIn('section_key', $publishedSectionKeys)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->pluck('item_key')
            ->all();
    }

    /**
     * @return array<string, list<string>>
     */
    public function itemKeysBySectionKey(): array
    {
        $publishedSectionKeys = $this->publishedSectionKeys();

        if ($publishedSectionKeys === []) {
            return [];
        }

        $map = [];

        $items = AnsafeFamilyMonitoringChecklistItem::query()
            ->whereIn('section_key', $publishedSectionKeys)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($items as $item) {
            $sectionKey = (string) $item->section_key;
            $map[$sectionKey] ??= [];
            $map[$sectionKey][] = $item->item_key;
        }

        return $map;
    }

    /**
     * @return list<string>
     */
    private function publishedSectionKeys(): array
    {
        return AnsafeFamilyMonitoringSection::query()
            ->where('section_key', '!=', '_page')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->pluck('section_key')
            ->all();
    }
}
