<?php

namespace Tests\Feature\Ansafe;

use App\Models\EducationVideo;
use App\Models\Patient;
use App\Models\User;
use App\Support\Ansafe\AnsafeDemoData;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Database\Seeders\AnsafeEducationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnsafeModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_ansafe_dashboard(): void
    {
        $this->get('/apps/ansafe')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_ansafe_routes(): void
    {
        $this->seed([
            AngsmartAnsafePatientSeeder::class,
            AnsafeEducationSeeder::class,
        ]);

        $user = User::factory()->nurse()->create();

        $dashboard = $this->actingAs($user)
            ->get('/apps/ansafe')
            ->assertOk()
            ->assertSee('Buka profil', false)
            ->assertSee('Nurse', false);

        $this->assertSame(
            1,
            substr_count($dashboard->getContent(), 'x-data="ansafeLiveDatetime()"'),
            'Live datetime should only appear in the desktop header, not on mobile.',
        );
        $this->actingAs($user)
            ->get('/apps/ansafe/patients')
            ->assertOk()
            ->assertSee('ansafe-col-education-video', false)
            ->assertSee('education_video_label', false);
        $this->actingAs($user)->get('/apps/ansafe/patients')->assertOk();
        $this->actingAs($user)->get('/apps/ansafe/education')->assertOk();
        $this->actingAs($user)
            ->get('/apps/ansafe/education/create')
            ->assertRedirect(route('apps.ansafe.education.index', ['create' => 1]));
        $this->actingAs($user)->get('/apps/ansafe/education/v1')->assertOk();
        $this->actingAs($user)->get('/apps/ansafe/patients/test-pasien-1/family-monitoring')->assertOk();
    }

    public function test_education_show_renders_youtube_iframe(): void
    {
        $this->seed([
            AngsmartAnsafePatientSeeder::class,
            AnsafeEducationSeeder::class,
        ]);

        $user = User::factory()->nurse()->create();
        $embedUrl = EducationVideo::query()->where('slug', 'v1')->value('embed_url');

        $this->actingAs($user)
            ->get('/apps/ansafe/education/v1')
            ->assertOk()
            ->assertSee($embedUrl, false)
            ->assertSee('<iframe', false)
            ->assertDontSee('<video', false);
    }

    public function test_education_create_form_includes_youtube_url_field(): void
    {
        $user = User::factory()->nurse()->create();

        $this->actingAs($user)
            ->get(route('apps.ansafe.education.index', ['create' => 1]))
            ->assertOk()
            ->assertSee('name="youtube_url"', false)
            ->assertSee('Link video YouTube', false);
    }

    public function test_education_index_exposes_youtube_thumbnail_urls(): void
    {
        $this->seed([AnsafeEducationSeeder::class]);

        $user = User::factory()->nurse()->create();

        $this->actingAs($user)
            ->get('/apps/ansafe/education')
            ->assertOk()
            ->assertSee('i.ytimg.com', false)
            ->assertSee('thumbnail_url', false);
    }

    public function test_education_store_persists_custom_thumbnail(): void
    {
        Storage::fake('public');

        $user = User::factory()->nurse()->create();
        $videoId = AnsafeDemoData::DEMO_YOUTUBE_VIDEO_ID;

        $this->actingAs($user)
            ->post('/apps/ansafe/education', [
                'youtube_url' => 'https://www.youtube.com/watch?v='.$videoId,
                'title' => 'Video dengan Thumbnail',
                'description' => 'Deskripsi',
                'category_id' => 'pasien',
                'thumbnail' => UploadedFile::fake()->image('thumb.jpg'),
            ])
            ->assertRedirect();

        $video = EducationVideo::query()->where('title', 'Video dengan Thumbnail')->firstOrFail();

        $this->assertNotNull($video->thumbnail_path);
        Storage::disk('public')->assertExists($video->thumbnail_path);
    }

    public function test_education_store_and_update_persist_to_database(): void
    {
        $this->seed([
            AngsmartAnsafePatientSeeder::class,
            AnsafeEducationSeeder::class,
        ]);

        $user = User::factory()->nurse()->create();

        $videoId = 'dQw4w9WgXcQ';

        $this->actingAs($user)
            ->post('/apps/ansafe/education', [
                'youtube_url' => 'https://www.youtube.com/watch?v='.$videoId,
                'title' => 'Video Demo Baru',
                'description' => 'Deskripsi demo',
                'category_id' => 'pasien',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('education_videos', [
            'title' => 'Video Demo Baru',
            'embed_url' => 'https://www.youtube.com/embed/'.$videoId,
        ]);

        $this->actingAs($user)
            ->post('/apps/ansafe/education', [
                'title' => 'Tanpa YouTube',
                'description' => 'Deskripsi demo',
                'category_id' => 'pasien',
            ])
            ->assertSessionHasErrors(['youtube_url'])
            ->assertSessionDoesntHaveErrors(['embed_url']);

        $this->actingAs($user)
            ->patch('/apps/ansafe/education/v1', [
                'youtube_url' => 'https://youtu.be/'.$videoId,
                'title' => 'Judul Diperbarui',
                'description' => 'Deskripsi diperbarui',
                'category_id' => 'keluarga',
            ])
            ->assertRedirect(route('apps.ansafe.education.show', 'v1'));

        $this->assertDatabaseHas('education_videos', [
            'slug' => 'v1',
            'title' => 'Judul Diperbarui',
        ]);
    }

    public function test_unknown_education_video_returns_not_found(): void
    {
        $user = User::factory()->nurse()->create();

        $this->actingAs($user)
            ->get('/apps/ansafe/education/tidak-ada')
            ->assertNotFound();
    }

    public function test_portal_engagement_appears_on_education_show_watched_list(): void
    {
        $this->seed([
            AngsmartAnsafePatientSeeder::class,
            AnsafeEducationSeeder::class,
        ]);

        $patientModel = Patient::query()->where('slug', 'test-pasien-2')->firstOrFail();
        $portalUser = User::factory()->forPatient($patientModel)->create();

        $this->actingAs($portalUser)
            ->post('/apps/ansafe/patient/engagement', [
                'video_id' => 'v4',
                'viewed_by' => 'pasien',
            ])
            ->assertRedirect(route('apps.ansafe.patient.index'));

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/ansafe/education/v4')
            ->assertOk()
            ->assertSee('Sudah menonton', false)
            ->assertSee('TEST_PASIEN_2', false)
            ->assertSee('Pasien', false)
            ->assertSee('TEST_PASIEN_1', false);
    }

    public function test_education_show_lists_seeded_engagements_in_watched_panel(): void
    {
        $this->seed([
            AngsmartAnsafePatientSeeder::class,
            AnsafeEducationSeeder::class,
        ]);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/ansafe/education/v1')
            ->assertOk()
            ->assertSee('Sudah menonton', false)
            ->assertSee('TEST_PASIEN_1', false)
            ->assertDontSee('Belum ada data penonton', false);
    }
}
