<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
        $response->assertSee('Keluar', false);
    }

    public function test_profile_breadcrumb_uses_last_page_title_and_url(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/angsmart')
            ->assertOk();

        $this->actingAs($nurse)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Dashboard', false)
            ->assertSee('Pengaturan Profil', false)
            ->assertSee('href="'.url('/apps/angsmart').'"', false);
    }

    public function test_profile_breadcrumb_falls_back_to_dashboard_without_prior_visit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('href="'.route('dashboard').'"', false)
            ->assertSee('>Dashboard</a>', false)
            ->assertSee('Kembali ke Dashboard', false);
    }

    public function test_patient_profile_shows_medical_record_fields_not_employee_labels(): void
    {
        $patient = Patient::factory()->create([
            'medical_record_no' => 'RM-TEST-01',
            'room_bed' => 'Melati 12',
        ]);

        $user = User::factory()
            ->patient()
            ->forPatient($patient)
            ->create([
                'username' => 'RM-TEST-01',
            ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('No. RM', false)
            ->assertSee('RM-TEST-01', false)
            ->assertSee('Kamar / Bed', false)
            ->assertSee('Melati 12', false)
            ->assertDontSee('NIP / ID', false)
            ->assertDontSee('Jabatan / Ruangan', false)
            ->assertDontSee('Preferensi Sistem', false);
    }

    public function test_nurse_profile_shows_employee_fields_without_preferences_tab(): void
    {
        $nurse = User::factory()->nurse()->create([
            'license_number' => 'NIP-123',
            'work_unit' => 'IGD',
        ]);

        $this->actingAs($nurse)
            ->get('/profile')
            ->assertOk()
            ->assertSee('NIP / ID Pegawai', false)
            ->assertSee('Jabatan / Ruangan', false)
            ->assertDontSee('Preferensi Sistem', false);
    }

    public function test_patient_cannot_patch_employee_fields_on_profile(): void
    {
        $patient = Patient::factory()->create();
        $user = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'license_number' => 'HACK',
                'work_unit' => 'HACK',
            ])
            ->assertSessionHasErrors(['license_number', 'work_unit']);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_authenticated_user_can_request_password_reset_link_from_profile(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->post('/profile/password-reset-link');

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile')
            ->assertSessionHas('status', 'password-reset-link-sent');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_profile_destroy_route_is_not_available(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->delete('/profile')
            ->assertMethodNotAllowed();
    }

    public function test_user_can_upload_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => UploadedFile::fake()->image('avatar.jpg'),
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
    }
}
