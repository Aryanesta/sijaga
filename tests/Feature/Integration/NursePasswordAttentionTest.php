<?php

namespace Tests\Feature\Integration;

use App\Enums\PasswordCredentialStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NursePasswordAttentionTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_list_nurse_password_attention_json(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        User::factory()->nurse()->withPendingPortalCredentialSetup()->create(['name' => 'Perawat Pending']);
        User::factory()->nurse()->withActivePortalCredential()->create(['name' => 'Perawat Aktif']);

        $response = $this->actingAs($superadmin)
            ->getJson(route('integration.nurses.data.password-attention'))
            ->assertOk();

        $payload = $response->json();
        $this->assertCount(1, $payload);
        $this->assertSame('Perawat Pending', $payload[0]['name']);
        $this->assertSame('Belum diatur', $payload[0]['password_credential_label']);
    }

    public function test_attention_count_matches_list(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        User::factory()->nurse()->create([
            'password_credential_status' => PasswordCredentialStatus::MustReset,
        ]);

        $count = $this->actingAs($superadmin)
            ->getJson(route('integration.nurses.data.password-attention.count'))
            ->json('count');

        $this->assertSame(1, $count);
    }

    public function test_nurse_cannot_access_nurse_password_attention_page(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get(route('integration.nurses.password-attention.index'))
            ->assertForbidden();
    }
}
