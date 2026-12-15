<?php

namespace Tests\Feature\Ansafe;

use App\Models\EducationVideo;
use App\Models\Patient;
use App\Models\User;
use App\Support\Ansafe\AnsafeDemoData;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeEducationSeeder;
use Database\Seeders\AnsafeFamilyMonitoringSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_access_ansafe_patient_portal(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $patient = User::factory()->forPatient($patientModel)->create([
            'name' => 'TEST_PASIEN_1',
        ]);

        $this->actingAs($patient)
            ->get('/apps/ansafe/patient')
            ->assertOk()
            ->assertSee('clinical-patient-portal-ambient', false)
            ->assertSee('portal-background-decor--ansafe', false)
            ->assertSee('TEST_PASIEN_1', false)
            ->assertSee('ansafe-patient-identity-gradient-card', false)
            ->assertSee('No. RM', false)
            ->assertSee('A-12', false)
            ->assertSee('Video', false)
            ->assertSee('aria-label="Buka profil"', false)
            ->assertSee('aria-label="Pemilih aplikasi"', false)
            ->assertSee('Keluar', false)
            ->assertSee('aria-label="Cari video"', false)
            ->assertSee('Semua', false)
            ->assertSee('Cara Mencegah Pasien Jatuh di Rumah Sakit', false)
            ->assertSee('Pasien', false)
            ->assertSee('Keluarga', false)
            ->assertDontSee('name="viewed_by"', false);
    }

    public function test_patient_portal_ok_on_repeated_requests_with_warmed_video_cache(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($patient)->get('/apps/ansafe/patient')->assertOk();
        $this->actingAs($patient)->get('/apps/ansafe/patient')->assertOk();
    }

    public function test_patient_portal_includes_youtube_embed_urls_for_videos(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $patient = User::factory()->forPatient($patientModel)->create([
            'name' => 'TEST_PASIEN_1',
        ]);

        $this->actingAs($patient)
            ->get('/apps/ansafe/patient')
            ->assertOk()
            ->assertSee('embed_url', false)
            ->assertSee(AnsafeDemoData::DEMO_YOUTUBE_VIDEO_ID, false)
            ->assertSee('activeVideo.embed_url', false)
            ->assertSee('thumbnail_url', false)
            ->assertSee('i.ytimg.com', false)
            ->assertDontSee('<video', false);
    }

    public function test_patient_portal_mfs_post_route_is_not_registered(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $user = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($user)
            ->post('/apps/ansafe/patient/assessment', [
                'selections' => [],
            ])
            ->assertNotFound();
    }

    public function test_patient_without_linked_record_cannot_access_portal(): void
    {
        $patient = User::factory()->patient()->create();

        $this->actingAs($patient)
            ->get('/apps/ansafe/patient')
            ->assertForbidden();
    }

    public function test_patient_can_access_family_monitoring_page(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeFamilyMonitoringSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $user = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($user)
            ->get(route('apps.ansafe.patient.family-monitoring'))
            ->assertOk();
    }

    public function test_patient_without_linked_record_cannot_access_family_monitoring(): void
    {
        $patient = User::factory()->patient()->create();

        $this->actingAs($patient)
            ->get(route('apps.ansafe.patient.family-monitoring'))
            ->assertForbidden();
    }

    public function test_portal_splits_education_videos_by_audience_section(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $user = User::factory()->forPatient($patientModel)->create();

        $pasienTitle = EducationVideo::query()->where('slug', 'v1')->value('title');
        $keluargaTitle = EducationVideo::query()->where('slug', 'v2')->value('title');

        $response = $this->actingAs($user)->get('/apps/ansafe/patient');

        $response->assertOk();
        $response->assertSee($pasienTitle, false);
        $response->assertSee($keluargaTitle, false);
        $response->assertSee('Tips Keselamatan di Rumah Setelah Pulang', false);
    }

    public function test_patient_cannot_access_staff_ansafe_dashboard(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $patientModel = Patient::query()->firstOrFail();
        $patient = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($patient)
            ->get('/apps/ansafe')
            ->assertForbidden();
    }

    public function test_patient_engagement_records_family_video_with_viewer_from_category(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-2')->firstOrFail();
        $user = User::factory()->forPatient($patientModel)->create();
        $videoId = EducationVideo::query()->where('slug', 'v2')->value('id');

        $this->actingAs($user)
            ->post('/apps/ansafe/patient/engagement', [
                'video_id' => 'v2',
            ])
            ->assertRedirect(route('apps.ansafe.patient.index'));

        $this->assertDatabaseHas('education_video_engagements', [
            'patient_id' => $patientModel->id,
            'education_video_id' => $videoId,
            'viewed_by' => 'FAMILY',
        ]);
    }

    public function test_patient_engagement_records_understood_with_correct_viewer(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $user = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($user)
            ->post('/apps/ansafe/patient/engagement', [
                'video_id' => 'v1',
            ])
            ->assertRedirect(route('apps.ansafe.patient.index'));

        $this->actingAs($user)
            ->get(route('apps.ansafe.patient.index'))
            ->assertOk()
            ->assertSee('id="ansafe-patient-session-flash"', false)
            ->assertSee('Terima kasih. Status pemahaman telah dicatat.', false)
            ->assertDontSee('ansafe-patient-status-alert', false);

        $this->assertDatabaseHas('education_video_engagements', [
            'patient_id' => $patientModel->id,
            'education_video_id' => EducationVideo::query()->where('slug', 'v1')->value('id'),
        ]);
    }

    public function test_patient_engagement_appears_on_staff_family_monitoring(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class, AnsafeEducationSeeder::class]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $patient = User::factory()->forPatient($patientModel)->create([
            'name' => 'TEST_PASIEN_1',
        ]);

        $videoTitle = EducationVideo::query()->where('slug', 'v1')->value('title');

        $this->actingAs($patient)
            ->post('/apps/ansafe/patient/engagement', [
                'video_id' => 'v1',
            ])
            ->assertRedirect(route('apps.ansafe.patient.index'));

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/ansafe/patients/test-pasien-1/family-monitoring')
            ->assertOk()
            ->assertSee($videoTitle, false)
            ->assertSee('Pasien', false);
    }

    public function test_non_patient_cannot_post_patient_engagement(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->post('/apps/ansafe/patient/engagement', [
                'video_id' => 'v1',
            ])
            ->assertForbidden();
    }
}
