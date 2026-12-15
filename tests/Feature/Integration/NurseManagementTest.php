<?php

namespace Tests\Feature\Integration;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class NurseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_nurse_management(): void
    {
        $this->get('/integration/nurses')->assertRedirect('/login');
    }

    public function test_nurse_cannot_access_nurse_management_page(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/integration/nurses')
            ->assertForbidden();
    }

    public function test_nurse_cannot_access_nurse_management_data(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->getJson('/integration/nurses/data')
            ->assertForbidden();
    }

    public function test_superadmin_can_access_nurse_management_page(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->get('/integration/nurses')
            ->assertOk()
            ->assertSee('integrationNurseCrud', false)
            ->assertSee('Memuat data perawat', false);
    }

    public function test_superadmin_can_list_nurse_users(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        User::factory()->nurse()->create(['username' => 'perawat-a', 'name' => 'Perawat A']);

        $this->actingAs($superadmin)
            ->getJson('/integration/nurses/data')
            ->assertOk()
            ->assertJsonFragment(['username' => 'perawat-a', 'name' => 'Perawat A']);
    }

    public function test_superadmin_can_create_nurse_who_can_login_with_default_password(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->postJson('/integration/nurses', [
                'name' => 'Perawat Baru',
                'username' => 'perawat-baru',
                'license_number' => 'NIP-001',
                'work_unit' => 'Ruang Angsoka',
            ])
            ->assertCreated()
            ->assertJsonFragment([
                'username' => 'perawat-baru',
                'name' => 'Perawat Baru',
            ]);

        $created = User::query()->where('username', 'perawat-baru')->firstOrFail();
        $this->assertTrue($created->hasRole(UserRole::Nurse));

        Auth::logout();

        $this->assertTrue(Auth::attempt([
            'username' => 'perawat-baru',
            'password' => 'password',
        ]));
    }

    public function test_superadmin_can_update_nurse_profile_without_changing_username(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $nurse = User::factory()->nurse()->create([
            'username' => 'perawat-lama',
            'name' => 'Nama Lama',
            'work_unit' => 'Unit Lama',
        ]);

        $this->actingAs($superadmin)
            ->putJson('/integration/nurses/'.$nurse->id, [
                'name' => 'Nama Baru',
                'license_number' => 'NIP-99',
                'work_unit' => 'Unit Baru',
            ])
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Nama Baru',
                'username' => 'perawat-lama',
                'work_unit' => 'Unit Baru',
            ]);

        $nurse->refresh();
        $this->assertSame('Nama Baru', $nurse->name);
        $this->assertSame('perawat-lama', $nurse->username);
    }

    public function test_superadmin_cannot_update_non_nurse_user(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $doctorRoleId = Role::idForName('Doctor');
        $doctor = User::factory()->create([
            'role_id' => $doctorRoleId,
            'username' => 'dokter-x',
        ]);

        $this->actingAs($superadmin)
            ->putJson('/integration/nurses/'.$doctor->id, [
                'name' => 'Should Fail',
            ])
            ->assertForbidden();
    }

    public function test_superadmin_can_delete_nurse_without_clinical_references(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $nurse = User::factory()->nurse()->create([
            'username' => 'perawat-hapus',
            'name' => 'Perawat Hapus',
        ]);

        $this->actingAs($superadmin)
            ->deleteJson('/integration/nurses/'.$nurse->id)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('message', 'Data perawat berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $nurse->id]);
    }

    public function test_nurse_cannot_delete_nurse_user(): void
    {
        $nurse = User::factory()->nurse()->create();
        $target = User::factory()->nurse()->create(['username' => 'target-nurse']);

        $this->actingAs($nurse)
            ->deleteJson('/integration/nurses/'.$target->id)
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_superadmin_cannot_delete_non_nurse_user(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $doctorRoleId = Role::idForName('Doctor');
        $doctor = User::factory()->create([
            'role_id' => $doctorRoleId,
            'username' => 'dokter-hapus',
        ]);

        $this->actingAs($superadmin)
            ->deleteJson('/integration/nurses/'.$doctor->id)
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $doctor->id]);
    }

    public function test_superadmin_cannot_delete_nurse_who_created_patients(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $nurse = User::factory()->nurse()->create(['username' => 'perawat-dengan-pasien']);
        Patient::factory()->create(['created_by' => $nurse->id]);

        $this->actingAs($superadmin)
            ->deleteJson('/integration/nurses/'.$nurse->id)
            ->assertUnprocessable()
            ->assertJsonPath(
                'message',
                'Akun perawat tidak dapat dihapus karena masih terhubung ke data pasien atau asesmen di sistem.',
            );

        $this->assertDatabaseHas('users', ['id' => $nurse->id]);
    }
}
