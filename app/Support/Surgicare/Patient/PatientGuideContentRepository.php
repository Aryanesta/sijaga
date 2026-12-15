<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideChecklistItem;
use App\Models\GuideContent;
use App\Support\Cache\MasterContentCache;

final class PatientGuideContentRepository
{
    /**
     * @return array<string, mixed>
     */
    public function educationPage(GuideType $guideType): array
    {
        return MasterContentCache::flexible(
            $this->cacheAspect($guideType, 'education_page'),
            MasterContentCache::guideContentTtl(),
            fn (): array => $this->buildEducationPage($guideType),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function buildEducationPage(GuideType $guideType): array
    {
        $pageMeta = GuideContent::query()
            ->where('guide_type', $guideType)
            ->where('section_key', '_page')
            ->where('is_published', true)
            ->firstOrFail();

        $blocks = GuideContent::query()
            ->where('guide_type', $guideType)
            ->where('section_key', '!=', '_page')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        $checklistBySection = GuideChecklistItem::query()
            ->where('guide_type', $guideType)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_key');

        $assembledBlocks = [];

        foreach ($blocks as $index => $block) {
            $sectionKey = (string) $block->section_key;
            $payload = $block->content ?? [];
            $items = $checklistBySection->get($sectionKey, collect());

            $assembledBlocks[] = array_merge(
                [
                    'key' => $sectionKey,
                    'display_letter' => GuideSectionDisplayLetter::fromListPosition($index + 1),
                    'heading' => $block->title,
                ],
                $payload,
                [
                    'checklist' => $items
                        ->map(static fn (GuideChecklistItem $item): array => [
                            'id' => $item->item_key,
                            'label' => $item->item_text,
                        ])
                        ->values()
                        ->all(),
                ],
            );
        }

        $pagePayload = $pageMeta->content ?? [];

        return array_merge(
            [
                'title' => $pageMeta->title,
            ],
            $pagePayload,
            ['blocks' => $assembledBlocks],
        );
    }

    /**
     * @return list<string>
     */
    public function masterChecklistItemKeys(GuideType $guideType): array
    {
        return MasterContentCache::flexible(
            $this->cacheAspect($guideType, 'master_checklist_keys'),
            MasterContentCache::guideContentTtl(),
            fn (): array => $this->loadMasterChecklistItemKeys($guideType),
        );
    }

    /**
     * @return list<string>
     */
    public function allChecklistItemKeys(GuideType $guideType): array
    {
        return MasterContentCache::flexible(
            $this->cacheAspect($guideType, 'all_checklist_keys'),
            MasterContentCache::guideContentTtl(),
            fn (): array => $this->loadAllChecklistItemKeys($guideType),
        );
    }

    /**
     * @return list<string>
     */
    private function loadMasterChecklistItemKeys(GuideType $guideType): array
    {
        $publishedSectionKeys = $this->publishedSectionKeys($guideType);

        if ($publishedSectionKeys === []) {
            return [];
        }

        return GuideChecklistItem::query()
            ->where('guide_type', $guideType)
            ->whereIn('section_key', $publishedSectionKeys)
            ->where('is_active', true)
            ->where('is_master', true)
            ->orderBy('sort_order')
            ->pluck('item_key')
            ->all();
    }

    /**
     * @return list<string>
     */
    private function loadAllChecklistItemKeys(GuideType $guideType): array
    {
        $publishedSectionKeys = $this->publishedSectionKeys($guideType);

        if ($publishedSectionKeys === []) {
            return [];
        }

        return GuideChecklistItem::query()
            ->where('guide_type', $guideType)
            ->whereIn('section_key', $publishedSectionKeys)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->pluck('item_key')
            ->all();
    }

    private function cacheAspect(GuideType $guideType, string $aspect): string
    {
        return 'surgicare:guide:'.$guideType->value.':'.$aspect;
    }

    /**
     * @return list<string>
     */
    private function publishedSectionKeys(GuideType $guideType): array
    {
        return GuideContent::query()
            ->where('guide_type', $guideType)
            ->where('section_key', '!=', '_page')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->pluck('section_key')
            ->all();
    }
}
