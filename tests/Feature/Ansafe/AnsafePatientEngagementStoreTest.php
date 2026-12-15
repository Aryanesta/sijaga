<?php

namespace Tests\Feature\Ansafe;

use App\Models\EducationVideo;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeEducationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnsafePatientEngagementStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_engagement_post_persists_with_admission_id(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientModel->load('activeAdmission');
        $video = EducationVideo::query()->where('is_published', true)->firstOrFail();

        $user = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($user)
            ->post(route('apps.ansafe.patient.engagement.store'), [
                'video_id' => $video->slug,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('education_video_engagements', [
            'patient_id' => $patientModel->id,
            'patient_admission_id' => $patientModel->activeAdmission?->id,
            'education_video_id' => $video->id,
        ]);
    }
}
