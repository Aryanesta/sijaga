<?php

namespace Tests\Feature\Integration;

use App\Enums\PasswordCredentialStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NursePasswordCredentialTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_force_password_reset_on_active_nurse(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $nurse = User::factory()->nurse()->withActivePortalCredential()->create();

        $this->actingAs($superadmin)
            ->postJson(route('integration.nurses.force-password-reset', $nurse))
            ->assertOk()
            ->assertJsonFragment(['password_credential_label' => 'Wajib ganti']);

        $this->assertSame(PasswordCredentialStatus::MustReset, $nurse->fresh()->password_credential_status);
    }

    public function test_new_nurse_has_pending_setup_status(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->postJson(route('integration.nurses.store'), [
                'name' => 'Perawat Baru',
                'username' => 'perawat-kred',
                'license_number' => null,
                'work_unit' => null,
            ])
            ->assertCreated();

        $created = User::query()->where('username', 'perawat-kred')->firstOrFail();
        $this->assertSame(PasswordCredentialStatus::PendingSetup, $created->password_credential_status);
    }
}
