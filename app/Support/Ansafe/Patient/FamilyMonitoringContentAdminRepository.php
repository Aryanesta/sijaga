<?php

namespace App\Support\Ansafe\Patient;

use App\Models\AnsafeFamilyMonitoringChecklistItem;
use App\Models\AnsafeFamilyMonitoringSection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class FamilyMonitoringContentAdminRepository
{
    /**
     * Admin catalog including unpublished sections and inactive checklist rows.
     *
     * @return array{
     *     page: array{title: string, is_published: bool, content: array<string, mixed>},
     *     sections: list<array<string, mixed>>
     * }
     */
    public function catalog(): array
    {
        $pageRow = AnsafeFamilyMonitoringSection::query()
            ->where('section_key', '_page')
            ->first();

        $sections = AnsafeFamilyMonitoringSection::query()
            ->where('section_key', '!=', '_page')
            ->orderBy('sort_order')
            ->get();

        $checklistBySection = AnsafeFamilyMonitoringChecklistItem::query()
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_key');

        $assembledSections = [];

        foreach ($sections as $section) {
            $sectionKey = (string) $section->section_key;
            $payload = $section->content ?? [];
            $items = $checklistBySection->get($sectionKey, collect());

            $assembledSections[] = [
                'id' => $section->id,
                'section_key' => $sectionKey,
                'title' => $section->title,
                'is_published' => (bool) $section->is_published,
                'sort_order' => (int) $section->sort_order,
                'why_important' => $payload['why_important'] ?? '',
                'topics' => $payload['topics'] ?? [],
                'family_notes' => $payload['family_notes'] ?? [],
                'checklist_items' => $items
                    ->map(static fn (AnsafeFamilyMonitoringChecklistItem $item): array => [
                        'id' => $item->id,
                        'item_key' => $item->item_key,
                        'item_text' => $item->item_text,
                        'sort_order' => (int) $item->sort_order,
                        'is_active' => (bool) $item->is_active,
                    ])
                    ->values()
                    ->all(),
            ];
        }

        return [
            'page' => [
                'title' => $pageRow?->title ?? '',
                'is_published' => (bool) ($pageRow?->is_published ?? false),
                'content' => $pageRow?->content ?? [],
            ],
            'sections' => $assembledSections,
        ];
    }

    /**
     * @param  array<string, mixed>  $pagePayload
     * @param  list<array<string, mixed>>  $sectionsPayload
     * @return array{catalog: array<string, mixed>, notices: list<string>}
     */
    public function sync(array $pagePayload, array $sectionsPayload): array
    {
        /** @var list<string> $notices */
        $notices = [];

        DB::transaction(function () use ($pagePayload, $sectionsPayload, &$notices): void {
            $this->syncPageRow($pagePayload);
            $this->normalizeSectionsSortOrder($sectionsPayload);
            $keptSectionIds = [];

            foreach ($sectionsPayload as $sectionData) {
                $section = $this->upsertSection($sectionData);
                $keptSectionIds[] = $section->id;
                $this->syncChecklistItemsForSection(
                    $section,
                    $sectionData['checklist_items'] ?? [],
                    $notices,
                );
            }

            $this->removeMissingSections($keptSectionIds, $notices);
        });

        return [
            'catalog' => $this->catalog(),
            'notices' => $notices,
        ];
    }

    /**
     * @return array{catalog: array<string, mixed>, notices: list<string>}
     */
    public function resetToDefaults(): array
    {
        $guide = FamilyMonitoringGuideContent::page();
        $catalog = $this->catalog();
        $sectionsByKey = collect($catalog['sections'])->keyBy('section_key');

        $pagePayload = [
            'title' => $guide['title'],
            'is_published' => true,
            'intro' => $guide['intro'],
            'disclaimer' => $guide['disclaimer'],
            'feedback_partial' => $guide['feedback_partial'],
            'feedback_complete' => $guide['feedback_complete'],
            'intro_why_body' => $guide['intro_why']['body'],
            'intro_why_main_steps' => $guide['intro_why']['main_steps'],
            'when_to_call_points' => $guide['when_to_call_nurse']['points'],
            'when_to_call_fall_paragraph' => $guide['when_to_call_nurse']['fall_paragraph'],
            'when_to_call_principle' => $guide['when_to_call_nurse']['principle'],
            'summary_checklist' => $guide['summary_checklist'],
        ];

        $sectionsPayload = [];

        foreach ($guide['blocks'] as $index => $block) {
            $existing = $sectionsByKey->get($block['key']);
            $existingItemsByKey = collect(
                is_array($existing) ? ($existing['checklist_items'] ?? []) : [],
            )->keyBy('item_key');

            $checklistItems = [];
            foreach ($block['checklist'] as $sortOrder => $item) {
                $existingItem = $existingItemsByKey->get($item['id']);

                $checklistItems[] = [
                    'id' => is_array($existingItem) ? ($existingItem['id'] ?? null) : null,
                    'item_key' => $item['id'],
                    'item_text' => $item['label'],
                    'sort_order' => $sortOrder + 1,
                    'is_active' => true,
                ];
            }

            $sectionsPayload[] = [
                'id' => is_array($existing) ? ($existing['id'] ?? null) : null,
                'section_key' => $block['key'],
                'title' => $block['heading'],
                'sort_order' => $index + 1,
                'is_published' => true,
                'why_important' => $block['why_important'],
                'topics' => $block['topics'],
                'family_notes' => $block['family_notes'] ?? [],
                'checklist_items' => $checklistItems,
            ];
        }

        return $this->sync($pagePayload, $sectionsPayload);
    }

    /**
     * @param  list<array<string, mixed>>  $sectionsPayload
     */
    private function normalizeSectionsSortOrder(array &$sectionsPayload): void
    {
        usort($sectionsPayload, function (array $left, array $right): int {
            $orderCompare = ((int) ($left['sort_order'] ?? 0)) <=> ((int) ($right['sort_order'] ?? 0));
            if ($orderCompare !== 0) {
                return $orderCompare;
            }

            $leftId = $left['id'] ?? null;
            $rightId = $right['id'] ?? null;
            if ($leftId !== null && $rightId !== null) {
                return ((int) $leftId) <=> ((int) $rightId);
            }

            return strcmp((string) ($left['section_key'] ?? ''), (string) ($right['section_key'] ?? ''));
        });

        foreach ($sectionsPayload as $index => &$section) {
            $section['sort_order'] = $index + 1;
        }
        unset($section);
    }

    /**
     * @param  array<string, mixed>  $pagePayload
     */
    private function syncPageRow(array $pagePayload): void
    {
        $pageRow = AnsafeFamilyMonitoringSection::query()
            ->where('section_key', '_page')
            ->first();

        $content = $this->buildPageContent($pagePayload);

        if ($pageRow !== null) {
            $existingContent = $pageRow->content ?? [];
            foreach (['feedback_partial', 'feedback_complete'] as $feedbackKey) {
                if (! array_key_exists($feedbackKey, $content) && isset($existingContent[$feedbackKey])) {
                    $content[$feedbackKey] = $existingContent[$feedbackKey];
                }
            }
        }

        if ($pageRow === null) {
            AnsafeFamilyMonitoringSection::query()->create([
                'section_key' => '_page',
                'title' => $this->sanitizeText((string) $pagePayload['title']),
                'content' => $content,
                'sort_order' => 0,
                'is_published' => (bool) ($pagePayload['is_published'] ?? false),
                'updated_at' => now(),
            ]);

            return;
        }

        $pageRow->update([
            'title' => $this->sanitizeText((string) $pagePayload['title']),
            'content' => $content,
            'is_published' => (bool) ($pagePayload['is_published'] ?? false),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $sectionData
     */
    private function upsertSection(array $sectionData): AnsafeFamilyMonitoringSection
    {
        $content = $this->buildSectionContent($sectionData);
        $sectionKey = (string) $sectionData['section_key'];

        if (! empty($sectionData['id'])) {
            $section = AnsafeFamilyMonitoringSection::query()
                ->whereKey($sectionData['id'])
                ->where('section_key', '!=', '_page')
                ->firstOrFail();

            $section->update([
                'title' => $this->sanitizeText((string) $sectionData['title']),
                'content' => $content,
                'sort_order' => (int) $sectionData['sort_order'],
                'is_published' => (bool) ($sectionData['is_published'] ?? false),
                'updated_at' => now(),
            ]);

            return $section->fresh();
        }

        if ($sectionKey === '' || $sectionKey === '_page') {
            $sectionKey = 'sec_'.Str::lower(Str::ulid());
        }

        return AnsafeFamilyMonitoringSection::query()->create([
            'section_key' => $sectionKey,
            'title' => $this->sanitizeText((string) $sectionData['title']),
            'content' => $content,
            'sort_order' => (int) $sectionData['sort_order'],
            'is_published' => (bool) ($sectionData['is_published'] ?? false),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $itemsPayload
     * @param  list<string>  $notices
     */
    private function syncChecklistItemsForSection(
        AnsafeFamilyMonitoringSection $section,
        array $itemsPayload,
        array &$notices,
    ): void {
        $sectionKey = (string) $section->section_key;
        $keptIds = [];

        foreach ($itemsPayload as $itemData) {
            $item = $this->upsertChecklistItem($sectionKey, $itemData);
            $keptIds[] = $item->id;
        }

        $existingItems = AnsafeFamilyMonitoringChecklistItem::query()
            ->where('section_key', $sectionKey)
            ->get();

        foreach ($existingItems as $existing) {
            if (in_array($existing->id, $keptIds, true)) {
                continue;
            }

            $this->retireOrDeleteChecklistItem($existing, $notices);
        }
    }

    /**
     * @param  array<string, mixed>  $itemData
     */
    private function upsertChecklistItem(string $sectionKey, array $itemData): AnsafeFamilyMonitoringChecklistItem
    {
        $attributes = [
            'item_text' => $this->sanitizeText((string) $itemData['item_text']),
            'sort_order' => (int) $itemData['sort_order'],
            'is_active' => (bool) ($itemData['is_active'] ?? true),
            'section_key' => $sectionKey,
        ];

        if (! empty($itemData['id'])) {
            $item = AnsafeFamilyMonitoringChecklistItem::query()
                ->whereKey($itemData['id'])
                ->firstOrFail();

            $item->update($attributes);

            return $item->fresh();
        }

        $itemKey = (string) ($itemData['item_key'] ?? '');
        if (str_starts_with($itemKey, 'draft_') || $itemKey === '') {
            $itemKey = 'fm-'.Str::lower(Str::ulid());
        }

        return AnsafeFamilyMonitoringChecklistItem::query()->create([
            'item_key' => $itemKey,
            ...$attributes,
        ]);
    }

    /**
     * @param  list<int>  $keptSectionIds
     * @param  list<string>  $notices
     */
    private function removeMissingSections(array $keptSectionIds, array &$notices): void
    {
        $orphanSections = AnsafeFamilyMonitoringSection::query()
            ->where('section_key', '!=', '_page')
            ->when($keptSectionIds !== [], fn ($query) => $query->whereNotIn('id', $keptSectionIds))
            ->get();

        foreach ($orphanSections as $section) {
            $this->retireOrDeleteSection($section, $notices);
        }
    }

    /**
     * @param  list<string>  $notices
     */
    private function retireOrDeleteSection(AnsafeFamilyMonitoringSection $section, array &$notices): void
    {
        $items = AnsafeFamilyMonitoringChecklistItem::query()
            ->where('section_key', $section->section_key)
            ->get();

        $hasAnswers = $items->contains(
            static fn (AnsafeFamilyMonitoringChecklistItem $item): bool => $item->hasPatientAnswers(),
        );

        if ($hasAnswers) {
            foreach ($items as $item) {
                $item->update(['is_active' => false]);
            }

            $section->update([
                'is_published' => false,
                'updated_at' => now(),
            ]);

            $notices[] = 'Materi "'.$section->title.'" tidak dihapus permanen karena sudah ada checklist keluarga. Materi disembunyikan dari portal pasien; riwayat jawaban tetap tersimpan.';

            return;
        }

        foreach ($items as $item) {
            $item->delete();
        }

        $section->delete();
    }

    /**
     * @param  list<string>  $notices
     */
    private function retireOrDeleteChecklistItem(AnsafeFamilyMonitoringChecklistItem $item, array &$notices): void
    {
        if ($item->hasPatientAnswers()) {
            $item->update(['is_active' => false]);
            $notices[] = 'Item checklist "'.$item->item_text.'" tidak dihapus karena sudah pernah dicentang keluarga. Item disembunyikan dari portal; jawaban lama tetap ada.';

            return;
        }

        $item->delete();
    }

    /**
     * @param  array<string, mixed>  $pagePayload
     * @return array<string, mixed>
     */
    private function buildPageContent(array $pagePayload): array
    {
        $mainSteps = array_values(array_filter(
            $pagePayload['intro_why_main_steps'] ?? [],
            static fn ($step): bool => is_string($step) && trim($step) !== '',
        ));

        $whenPoints = array_values(array_filter(
            $pagePayload['when_to_call_points'] ?? [],
            static fn ($point): bool => is_string($point) && trim($point) !== '',
        ));

        $summary = [];
        foreach ($pagePayload['summary_checklist'] ?? [] as $row) {
            if (! is_array($row)) {
                continue;
            }

            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '') {
                continue;
            }

            $summary[] = [
                'step' => (string) ($row['step'] ?? ''),
                'label' => $this->sanitizeText($label),
            ];
        }

        $content = [
            'intro' => $this->sanitizeText((string) ($pagePayload['intro'] ?? '')),
            'disclaimer' => $this->sanitizeText((string) ($pagePayload['disclaimer'] ?? '')),
            'intro_why' => [
                'body' => $this->sanitizeText((string) ($pagePayload['intro_why_body'] ?? '')),
                'main_steps' => array_map(fn (string $step): string => $this->sanitizeText($step), $mainSteps),
            ],
            'when_to_call_nurse' => [
                'points' => array_map(fn (string $point): string => $this->sanitizeText($point), $whenPoints),
                'fall_paragraph' => $this->sanitizeText((string) ($pagePayload['when_to_call_fall_paragraph'] ?? '')),
                'principle' => $this->sanitizeText((string) ($pagePayload['when_to_call_principle'] ?? '')),
            ],
            'summary_checklist' => $summary,
        ];

        if (array_key_exists('feedback_partial', $pagePayload)) {
            $content['feedback_partial'] = $this->sanitizeText((string) $pagePayload['feedback_partial']);
        }

        if (array_key_exists('feedback_complete', $pagePayload)) {
            $content['feedback_complete'] = $this->sanitizeText((string) $pagePayload['feedback_complete']);
        }

        return $content;
    }

    /**
     * @param  array<string, mixed>  $sectionData
     * @return array<string, mixed>
     */
    private function buildSectionContent(array $sectionData): array
    {
        $topics = [];
        foreach ($sectionData['topics'] ?? [] as $topic) {
            if (! is_array($topic)) {
                continue;
            }

            $points = array_values(array_filter(
                $topic['points'] ?? [],
                static fn ($point): bool => is_string($point) && trim($point) !== '',
            ));

            $topics[] = [
                'title' => $this->sanitizeText((string) ($topic['title'] ?? '')),
                'points' => array_map(fn (string $point): string => $this->sanitizeText($point), $points),
            ];
        }

        $familyNotes = array_values(array_filter(
            $sectionData['family_notes'] ?? [],
            static fn ($note): bool => is_string($note) && trim($note) !== '',
        ));

        return [
            'why_important' => $this->sanitizeText((string) ($sectionData['why_important'] ?? '')),
            'topics' => $topics,
            'family_notes' => array_map(fn (string $note): string => $this->sanitizeText($note), $familyNotes),
        ];
    }

    private function sanitizeText(string $value): string
    {
        return trim(strip_tags($value));
    }
}
