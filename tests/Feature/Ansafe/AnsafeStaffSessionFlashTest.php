<?php

namespace Tests\Feature\Ansafe;

use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnsafeStaffSessionFlashTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_layout_exposes_session_status_for_swal(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->withSession(['status' => 'Video edukasi tersimpan.'])
            ->get(route('apps.ansafe.education.index'))
            ->assertOk()
            ->assertSee('id="ansafe-session-flash"', false)
            ->assertSee('Video edukasi tersimpan.', false);
    }

    public function test_staff_layout_exposes_validation_errors_for_swal(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse);

        $this->followingRedirects()
            ->from(route('apps.ansafe.education.index'))
            ->post(route('apps.ansafe.education.store'), [
                'youtube_url' => '',
                'title' => '',
                'category_id' => 'pasien',
            ])
            ->assertOk()
            ->assertSee('id="ansafe-validation-flash"', false)
            ->assertSee('Link video YouTube wajib diisi.', false)
            ->assertDontSee('embed url', false);
    }
}
