<?php

namespace Tests\Feature\Auth;

use App\Enums\PasswordCredentialStatus;
use App\Models\User;
use App\Models\UserSecurityAnswer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalPasswordRequiredResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_must_reset_user_is_redirected_to_required_reset_page(): void
    {
        $nurse = User::factory()->nurse()->create([
            'password_credential_status' => PasswordCredentialStatus::MustReset,
        ]);

        $this->actingAs($nurse)
            ->get(route('dashboard'))
            ->assertRedirect(route('account.password.required'));
    }

    public function test_user_can_reset_with_current_password(): void
    {
        $nurse = User::factory()->nurse()->create([
            'password' => Hash::make('old-password'),
            'password_credential_status' => PasswordCredentialStatus::MustReset,
        ]);

        $this->actingAs($nurse)
            ->post(route('account.password.required.store'), [
                'verification_mode' => 'password',
                'current_password' => 'old-password',
                'password' => 'New-Secure-Pass2!',
                'password_confirmation' => 'New-Secure-Pass2!',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertSame(PasswordCredentialStatus::Active, $nurse->fresh()->password_credential_status);
    }

    public function test_user_can_reset_with_security_answers(): void
    {
        $nurse = User::factory()->nurse()->create([
            'password_credential_status' => PasswordCredentialStatus::MustReset,
        ]);

        UserSecurityAnswer::query()->create([
            'user_id' => $nurse->id,
            'question_key' => 'maternal_grandfather',
            'answer_hash' => Hash::make('budi'),
        ]);

        $this->actingAs($nurse)
            ->post(route('account.password.required.store'), [
                'verification_mode' => 'questions',
                'answers' => ['maternal_grandfather' => 'Budi'],
                'password' => 'New-Secure-Pass3!',
                'password_confirmation' => 'New-Secure-Pass3!',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertSame(PasswordCredentialStatus::Active, $nurse->fresh()->password_credential_status);
    }
}
