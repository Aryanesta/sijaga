<?php

namespace Tests\Feature\Ansafe;

use App\Enums\Ansafe\EducationEngagementViewer;
use App\Models\EducationVideo;
use App\Models\EducationVideoEngagement;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeEducationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnsafeFamilyMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_family_monitoring_shows_engagement_not_demo_copy(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');
        $video = EducationVideo::query()->firstOrFail();

        EducationVideoEngagement::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'education_video_id' => $video->id,
            'viewed_by' => EducationEngagementViewer::Family,
            'recorded_at' => now(),
        ]);

        $this->actingAs($nurse)
            ->get(route('apps.ansafe.patients.family-monitoring', $patient))
            ->assertOk()
            ->assertSee($video->title, false)
            ->assertDontSee('Penggunaan bel perawat', false);
    }
}
