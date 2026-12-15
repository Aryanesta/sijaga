<?php

namespace Database\Seeders;

use App\Enums\Ansafe\EducationEngagementViewer;
use App\Enums\Ansafe\EducationVideoCategory;
use App\Models\EducationVideo;
use App\Models\EducationVideoEngagement;
use App\Models\Patient;
use App\Support\Ansafe\AnsafeDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AnsafeEducationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (AnsafeDemoData::educationVideos() as $video) {
            $durationParts = explode(':', $video['duration']);
            $seconds = ((int) ($durationParts[0] ?? 0)) * 60 + (int) ($durationParts[1] ?? 0);

            $record = EducationVideo::query()->updateOrCreate(
                ['slug' => $video['id']],
                [
                    'title' => $video['title'],
                    'description' => $video['description'],
                    'category' => EducationVideoCategory::fromFrontendId($video['category_id']),
                    'embed_url' => AnsafeDemoData::demoYoutubeEmbedUrl(),
                    'duration_seconds' => $seconds > 0 ? $seconds : 300,
                    'is_published' => true,
                    'created_at' => now(),
                ],
            );

            foreach ($video['watch_events'] ?? [] as $event) {
                $patient = Patient::query()->where('slug', $event['patient_slug'])->first();
                if ($patient === null) {
                    continue;
                }

                EducationVideoEngagement::query()->firstOrCreate(
                    [
                        'patient_id' => $patient->id,
                        'education_video_id' => $record->id,
                        'viewed_by' => EducationEngagementViewer::fromFrontend($event['viewed_by']),
                        'recorded_at' => Carbon::parse($event['viewed_at']),
                    ],
                    ['notes' => null],
                );
            }
        }
    }
}
