<?php

namespace Database\Seeders;

use App\Models\AnsafeFamilyMonitoringChecklistItem;
use App\Models\AnsafeFamilyMonitoringSection;
use App\Support\Ansafe\Patient\FamilyMonitoringGuideContent;
use Illuminate\Database\Seeder;

class AnsafeFamilyMonitoringSeeder extends Seeder
{
    public function run(): void
    {
        $page = FamilyMonitoringGuideContent::page();

        AnsafeFamilyMonitoringSection::query()->updateOrCreate(
            ['section_key' => '_page'],
            [
                'title' => $page['title'],
                'content' => [
                    'intro' => $page['intro'],
                    'disclaimer' => $page['disclaimer'],
                    'feedback_partial' => $page['feedback_partial'],
                    'feedback_complete' => $page['feedback_complete'],
                    'intro_why' => $page['intro_why'],
                    'when_to_call_nurse' => $page['when_to_call_nurse'],
                    'summary_checklist' => $page['summary_checklist'],
                ],
                'sort_order' => 0,
                'is_published' => true,
                'updated_at' => now(),
            ],
        );

        foreach ($page['blocks'] as $index => $block) {
            AnsafeFamilyMonitoringSection::query()->updateOrCreate(
                ['section_key' => $block['key']],
                [
                    'title' => $block['heading'],
                    'content' => [
                        'why_important' => $block['why_important'],
                        'topics' => $block['topics'],
                        'family_notes' => $block['family_notes'] ?? [],
                    ],
                    'sort_order' => $index + 1,
                    'is_published' => true,
                    'updated_at' => now(),
                ],
            );

            foreach ($block['checklist'] as $sortOrder => $item) {
                AnsafeFamilyMonitoringChecklistItem::query()->updateOrCreate(
                    ['item_key' => $item['id']],
                    [
                        'section_key' => $block['key'],
                        'item_text' => $item['label'],
                        'sort_order' => $sortOrder + 1,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
