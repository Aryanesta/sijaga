<?php

namespace Tests\Feature\Ansafe;

use App\Models\EducationVideo;
use App\Models\EducationVideoEngagement;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeEducationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EducationVideoLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function seedEducation(): User
    {
        $this->seed([
            AngsmartAnsafePatientSeeder::class,
            AnsafeEducationSeeder::class,
        ]);

        return User::factory()->nurse()->create();
    }

    public function test_unpublish_hides_video_from_patient_portal(): void
    {
        $nurse = $this->seedEducation();

        $video = EducationVideo::query()->where('slug', 'v1')->firstOrFail();
        $title = $video->title;

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientUser = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($nurse)
            ->patch(route('apps.ansafe.education.unpublish', $video))
            ->assertRedirect(route('apps.ansafe.education.show', $video))
            ->assertSessionHas('status', 'Video dinonaktifkan.');

        $this->assertFalse($video->fresh()->is_published);

        $this->actingAs($patientUser)
            ->get('/apps/ansafe/patient')
            ->assertOk()
            ->assertDontSee($title, false);
    }

    public function test_unpublished_video_still_appears_in_staff_gallery_with_nonaktif_badge(): void
    {
        $nurse = $this->seedEducation();

        $video = EducationVideo::query()->where('slug', 'v1')->firstOrFail();
        $video->update(['is_published' => false]);

        $this->actingAs($nurse)
            ->get(route('apps.ansafe.education.index'))
            ->assertOk()
            ->assertSee($video->title, false)
            ->assertSee('Nonaktif', false);
    }

    public function test_publish_restores_video_on_patient_portal(): void
    {
        $nurse = $this->seedEducation();

        $video = EducationVideo::query()->where('slug', 'v1')->firstOrFail();
        $video->update(['is_published' => false]);
        $title = $video->title;

        $patientModel = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patientUser = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($nurse)
            ->patch(route('apps.ansafe.education.publish', $video))
            ->assertRedirect(route('apps.ansafe.education.show', $video))
            ->assertSessionHas('status', 'Video diaktifkan kembali.');

        $this->assertTrue($video->fresh()->is_published);

        $this->actingAs($patientUser)
            ->get('/apps/ansafe/patient')
            ->assertOk()
            ->assertSee($title, false);
    }

    public function test_destroy_removes_video_engagements_and_thumbnail(): void
    {
        Storage::fake('public');

        $nurse = $this->seedEducation();

        $video = EducationVideo::query()->where('slug', 'v1')->firstOrFail();
        $patient = Patient::query()->firstOrFail();

        $path = UploadedFile::fake()->image('thumb.jpg')->store('ansafe/education-thumbnails', 'public');
        $video->update(['thumbnail_path' => $path]);

        EducationVideoEngagement::query()->create([
            'patient_id' => $patient->id,
            'education_video_id' => $video->id,
            'viewed_by' => 'PATIENT',
            'recorded_at' => now(),
        ]);

        $slug = $video->slug;
        $videoId = $video->id;

        $this->actingAs($nurse)
            ->delete(route('apps.ansafe.education.destroy', $video))
            ->assertRedirect(route('apps.ansafe.education.index'))
            ->assertSessionHas('status', 'Video dihapus.');

        $this->assertDatabaseMissing('education_videos', ['id' => $videoId]);
        $this->assertDatabaseMissing('education_video_engagements', [
            'education_video_id' => $videoId,
        ]);
        Storage::disk('public')->assertMissing($path);

        $this->actingAs($nurse)
            ->get(route('apps.ansafe.education.show', $slug))
            ->assertNotFound();
    }

    public function test_education_show_exposes_lifecycle_forms(): void
    {
        $nurse = $this->seedEducation();

        $this->actingAs($nurse)
            ->get(route('apps.ansafe.education.show', 'v1'))
            ->assertOk()
            ->assertSee('Kelola video', false)
            ->assertSee(route('apps.ansafe.education.unpublish', 'v1'), false)
            ->assertSee(route('apps.ansafe.education.destroy', 'v1'), false);
    }

    public function test_education_store_success_exposes_session_flash_element(): void
    {
        $nurse = $this->seedEducation();

        $this->actingAs($nurse)
            ->post(route('apps.ansafe.education.store'), [
                'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                'title' => 'Video lifecycle test',
                'description' => 'Deskripsi',
                'category_id' => 'pasien',
            ])
            ->assertRedirect();

        $video = EducationVideo::query()->where('title', 'Video lifecycle test')->firstOrFail();

        $this->actingAs($nurse)
            ->withSession(['status' => 'Video disimpan.'])
            ->get(route('apps.ansafe.education.show', $video))
            ->assertOk()
            ->assertSee('id="ansafe-session-flash"', false)
            ->assertSee('Video disimpan.', false);
    }

    public function test_education_index_includes_create_video_form(): void
    {
        $nurse = $this->seedEducation();

        $this->actingAs($nurse)
            ->get(route('apps.ansafe.education.index'))
            ->assertOk()
            ->assertSee(route('apps.ansafe.education.store'), false)
            ->assertSee('Tambah Video YouTube', false)
            ->assertDontSee(route('apps.ansafe.education.create'), false);
    }

    public function test_education_create_route_redirects_to_index_with_create_flag(): void
    {
        $nurse = $this->seedEducation();

        $this->actingAs($nurse)
            ->get(route('apps.ansafe.education.create'))
            ->assertRedirect(route('apps.ansafe.education.index', ['create' => 1]));
    }

    public function test_education_store_validation_redirects_back_to_index(): void
    {
        $nurse = $this->seedEducation();

        $this->actingAs($nurse)
            ->from(route('apps.ansafe.education.index'))
            ->post(route('apps.ansafe.education.store'), [
                'youtube_url' => '',
                'title' => '',
                'category_id' => 'pasien',
            ])
            ->assertRedirect(route('apps.ansafe.education.index'))
            ->assertSessionHasErrors(['youtube_url', 'title']);
    }
}
