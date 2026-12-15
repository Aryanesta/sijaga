<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideChecklistItem;
use App\Models\GuideContent;
use App\Support\Cache\PatientGuideContentCache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class PatientGuideContentAdminRepository
{
    /**
     * Read-only catalog for admin UI (includes unpublished sections and inactive checklist rows).
     *
     * @return array{
     *     page: array{
     *         title: string,
     *         is_published: bool,
     *         content: array<string, mixed>
     *     },
     *     sections: list<array{
     *         id: int,
     *         section_key: string,
     *         title: string,
     *         is_published: bool,
     *         sort_order: int,
     *         content: array<string, mixed>,
     *         checklist_items: list<array{
     *             id: int,
     *             item_key: string,
     *             item_text: string,
     *             sort_order: int,
     *             is_active: bool,
     *             is_master: bool
     *         }>
     *     }>
     * }
     */
    public function catalog(GuideType $guideType): array
    {
        $pageRow = GuideContent::query()
            ->where('guide_type', $guideType)
            ->where('section_key', '_page')
            ->first();

        $sections = GuideContent::query()
            ->where('guide_type', $guideType)
            ->where('section_key', '!=', '_page')
            ->orderBy('sort_order')
            ->get();

        $checklistBySection = GuideChecklistItem::query()
            ->where('guide_type', $guideType)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_key');

        $assembledSections = [];

        foreach ($sections as $section) {
            $sectionKey = (string) $section->section_key;
            $items = $checklistBySection->get($sectionKey, collect());

            $assembledSections[] = [
                'id' => $section->id,
                'section_key' => $sectionKey,
                'title' => $section->title,
                'is_published' => (bool) $section->is_published,
                'sort_order' => (int) $section->sort_order,
                'content' => $section->content ?? [],
                'checklist_items' => $items
                    ->map(static fn (GuideChecklistItem $item): array => [
                        'id' => $item->id,
                        'item_key' => $item->item_key,
                        'item_text' => $item->item_text,
                        'sort_order' => (int) $item->sort_order,
                        'is_active' => (bool) $item->is_active,
                        'is_master' => (bool) $item->is_master,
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
     * Sync page settings, sections, and checklist items for a guide type.
     *
     * @param  array<string, mixed>  $pagePayload
     * @param  list<array<string, mixed>>  $sectionsPayload
     * @return array{catalog: array<string, mixed>, notices: list<string>}
     */
    public function sync(GuideType $guideType, array $pagePayload, array $sectionsPayload): array
    {
        /** @var list<string> $notices */
        $notices = [];

        DB::transaction(function () use ($guideType, $pagePayload, $sectionsPayload, &$notices): void {
            $this->syncPageRow($guideType, $pagePayload);
            $this->normalizeSectionsSortOrder($sectionsPayload);
            $keptSectionIds = [];

            foreach ($sectionsPayload as $sectionData) {
                $section = $this->upsertSection($guideType, $sectionData);
                $keptSectionIds[] = $section->id;
                $this->syncChecklistItemsForSection(
                    $guideType,
                    $section,
                    $sectionData['checklist_items'] ?? [],
                    $notices,
                );
            }

            $this->removeMissingSections($guideType, $keptSectionIds, $notices);
        });

        PatientGuideContentCache::forgetGuideType($guideType);

        return [
            'catalog' => $this->catalog($guideType),
            'notices' => $notices,
        ];
    }

    /**
     * @return array{catalog: array<string, mixed>, notices: list<string>}
     */
    public function resetToDefaults(GuideType $guideType): array
    {
        $guidePage = $this->defaultGuidePage($guideType);
        $blocks = $guidePage['blocks'];
        unset($guidePage['blocks']);

        $pagePayload = [
            'title' => $guidePage['title'],
            'is_published' => true,
            'intro' => $guidePage['intro'],
            'disclaimer' => $guidePage['disclaimer'],
            'feedback_partial' => $guidePage['feedback_partial'],
            'feedback_complete' => $guidePage['feedback_complete'],
        ];

        if ($guideType === GuideType::Family) {
            $pagePayload['question_notes_title'] = $guidePage['question_notes_title'] ?? '';
            $pagePayload['question_notes_placeholder'] = $guidePage['question_notes_placeholder'] ?? '';
            $pagePayload['why_family_body'] = $guidePage['why_family_role']['body'] ?? '';
            $pagePayload['why_family_points'] = $guidePage['why_family_role']['points'] ?? [];
        }

        $catalog = $this->catalog($guideType);
        $sectionsByKey = collect($catalog['sections'])->keyBy('section_key');
        $sectionsPayload = [];

        foreach ($blocks as $index => $block) {
            $sectionKey = (string) $block['key'];
            $existing = $sectionsByKey->get($sectionKey);
            $existingItemsByKey = collect(
                is_array($existing) ? ($existing['checklist_items'] ?? []) : [],
            )->keyBy('item_key');

            $sectionContent = $block;
            unset($sectionContent['key'], $sectionContent['heading'], $sectionContent['checklist']);

            $checklistItems = [];
            foreach ($block['checklist'] ?? [] as $sortOrder => $item) {
                $existingItem = $existingItemsByKey->get($item['id']);

                $checklistItems[] = [
                    'id' => is_array($existingItem) ? ($existingItem['id'] ?? null) : null,
                    'item_key' => $item['id'],
                    'item_text' => $item['label'],
                    'sort_order' => $sortOrder + 1,
                    'is_active' => true,
                    'is_master' => true,
                ];
            }

            $sectionsPayload[] = [
                'id' => is_array($existing) ? ($existing['id'] ?? null) : null,
                'section_key' => $sectionKey,
                'title' => $block['heading'],
                'sort_order' => $index + 1,
                'is_published' => true,
                'why_important' => $sectionContent['why_important'] ?? '',
                'summary' => $sectionContent['summary'] ?? '',
                'badge' => $sectionContent['badge'] ?? '',
                'topics' => $sectionContent['topics'] ?? [],
                'restrictions' => $sectionContent['restrictions'] ?? [],
                'checklist_items' => $checklistItems,
            ];
        }

        return $this->sync($guideType, $pagePayload, $sectionsPayload);
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultGuidePage(GuideType $guideType): array
    {
        return match ($guideType) {
            GuideType::PreOp => PreOperativeGuideContent::page(),
            GuideType::PostOp => PostOperativeGuideContent::page(),
            GuideType::Family => FamilySupportGuideContent::page(),
        };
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
    private function syncPageRow(GuideType $guideType, array $pagePayload): void
    {
        $content = $this->buildPageContent($guideType, $pagePayload);

        $pageRow = GuideContent::query()
            ->where('guide_type', $guideType)
            ->where('section_key', '_page')
            ->first();

        if ($pageRow === null) {
            GuideContent::query()->create([
                'guide_type' => $guideType,
                'section_key' => '_page',
                'title' => $pagePayload['title'],
                'content' => $content,
                'sort_order' => 0,
                'is_published' => (bool) ($pagePayload['is_published'] ?? false),
            ]);

            return;
        }

        $pageRow->update([
            'title' => $pagePayload['title'],
            'content' => $content,
            'is_published' => (bool) ($pagePayload['is_published'] ?? false),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $sectionData
     */
    private function upsertSection(GuideType $guideType, array $sectionData): GuideContent
    {
        $content = $this->buildSectionContent($guideType, $sectionData);
        $sectionKey = (string) $sectionData['section_key'];

        if (! empty($sectionData['id'])) {
            $section = GuideContent::query()
                ->where('guide_type', $guideType)
                ->whereKey($sectionData['id'])
                ->firstOrFail();

            $section->update([
                'title' => $sectionData['title'],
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

        return GuideContent::query()->create([
            'guide_type' => $guideType,
            'section_key' => $sectionKey,
            'title' => $sectionData['title'],
            'content' => $content,
            'sort_order' => (int) $sectionData['sort_order'],
            'is_published' => (bool) ($sectionData['is_published'] ?? false),
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $itemsPayload
     * @param  list<string>  $notices
     */
    private function syncChecklistItemsForSection(
        GuideType $guideType,
        GuideContent $section,
        array $itemsPayload,
        array &$notices,
    ): void {
        $sectionKey = (string) $section->section_key;
        $keptIds = [];

        foreach ($itemsPayload as $itemData) {
            $item = $this->upsertChecklistItem($guideType, $sectionKey, $itemData);
            $keptIds[] = $item->id;
        }

        $existingItems = GuideChecklistItem::query()
            ->where('guide_type', $guideType)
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
    private function upsertChecklistItem(
        GuideType $guideType,
        string $sectionKey,
        array $itemData,
    ): GuideChecklistItem {
        $attributes = [
            'item_text' => $itemData['item_text'],
            'sort_order' => (int) $itemData['sort_order'],
            'is_active' => (bool) ($itemData['is_active'] ?? true),
            'is_master' => (bool) ($itemData['is_master'] ?? true),
            'section_key' => $sectionKey,
        ];

        if (! empty($itemData['id'])) {
            $item = GuideChecklistItem::query()
                ->where('guide_type', $guideType)
                ->whereKey($itemData['id'])
                ->firstOrFail();

            $item->update($attributes);

            return $item->fresh();
        }

        $itemKey = (string) $itemData['item_key'];
        if (str_starts_with($itemKey, 'draft_') || $itemKey === '') {
            $itemKey = 'item_'.Str::lower(Str::ulid());
        }

        return GuideChecklistItem::query()->create([
            'guide_type' => $guideType,
            'item_key' => $itemKey,
            'section_key' => $sectionKey,
            ...$attributes,
        ]);
    }

    /**
     * @param  list<int>  $keptSectionIds
     * @param  list<string>  $notices
     */
    private function removeMissingSections(GuideType $guideType, array $keptSectionIds, array &$notices): void
    {
        $orphanSections = GuideContent::query()
            ->where('guide_type', $guideType)
            ->where('section_key', '!=', '_page')
            ->when($keptSectionIds !== [], fn ($query) => $query->whereNotIn('id', $keptSectionIds))
            ->when($keptSectionIds === [], fn ($query) => $query)
            ->get();

        foreach ($orphanSections as $section) {
            $this->retireOrDeleteSection($guideType, $section, $notices);
        }
    }

    /**
     * @param  list<string>  $notices
     */
    private function retireOrDeleteSection(GuideType $guideType, GuideContent $section, array &$notices): void
    {
        $items = GuideChecklistItem::query()
            ->where('guide_type', $guideType)
            ->where('section_key', $section->section_key)
            ->get();

        $hasAnswers = $items->contains(
            static fn (GuideChecklistItem $item): bool => $item->answers()->exists(),
        );

        if ($hasAnswers) {
            foreach ($items as $item) {
                $item->update(['is_active' => false]);
            }

            $section->update([
                'is_published' => false,
                'updated_at' => now(),
            ]);

            $notices[] = 'Materi "'.$section->title.'" tidak dihapus permanen karena sudah ada checklist pasien. Materi disembunyikan dari portal pasien; riwayat jawaban tetap tersimpan.';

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
    private function retireOrDeleteChecklistItem(GuideChecklistItem $item, array &$notices): void
    {
        if ($item->answers()->exists()) {
            $item->update(['is_active' => false]);
            $notices[] = 'Item checklist "'.$item->item_text.'" tidak dihapus karena sudah pernah dicentang pasien. Item disembunyikan dari checklist portal; jawaban lama tetap ada.';

            return;
        }

        $item->delete();
    }

    /**
     * @param  array<string, mixed>  $pagePayload
     * @return array<string, mixed>
     */
    private function buildPageContent(GuideType $guideType, array $pagePayload): array
    {
        $content = [
            'intro' => $pagePayload['intro'] ?? '',
            'disclaimer' => $pagePayload['disclaimer'] ?? '',
            'feedback_partial' => $pagePayload['feedback_partial'] ?? '',
            'feedback_complete' => $pagePayload['feedback_complete'] ?? '',
        ];

        if ($guideType === GuideType::Family) {
            $content['question_notes_title'] = $pagePayload['question_notes_title'] ?? '';
            $content['question_notes_placeholder'] = $pagePayload['question_notes_placeholder'] ?? '';
            $content['why_family_role'] = [
                'body' => $pagePayload['why_family_body'] ?? '',
                'points' => array_values(array_filter(
                    $pagePayload['why_family_points'] ?? [],
                    static fn ($point): bool => is_string($point) && trim($point) !== '',
                )),
            ];
        }

        return $content;
    }

    /**
     * @param  array<string, mixed>  $sectionData
     * @return array<string, mixed>
     */
    private function buildSectionContent(GuideType $guideType, array $sectionData): array
    {
        $content = [
            'topics' => $sectionData['topics'] ?? [],
            'restrictions' => $sectionData['restrictions'] ?? [],
        ];

        if ($guideType === GuideType::Family) {
            $content['summary'] = $sectionData['summary'] ?? '';
            $content['badge'] = $sectionData['badge'] ?? '';
        } else {
            $content['why_important'] = $sectionData['why_important'] ?? '';
        }

        return $content;
    }
}
