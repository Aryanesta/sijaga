<?php

namespace Tests\Feature\Auth;

use App\Enums\PasswordCredentialStatus;
use App\Models\Patient;
use App\Models\User;
use App\Models\UserSecurityAnswer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPasswordSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_setup_user_is_redirected_to_setup_from_dashboard(): void
    {
        $nurse = User::factory()->nurse()->withPendingPortalCredentialSetup()->create();

        $this->actingAs($nurse)
            ->get(route('dashboard'))
            ->assertRedirect(route('account.password.setup'));
    }

    public function test_pending_setup_patient_is_redirected_to_setup_from_dashboard(): void
    {
        $patient = Patient::factory()->create();
        $portalUser = User::factory()->patient()->forPatient($patient)->withPendingPortalCredentialSetup()->create();

        $this->actingAs($portalUser)
            ->get(route('dashboard'))
            ->assertRedirect(route('account.password.setup'));
    }

    public function test_user_can_complete_initial_password_setup(): void
    {
        $nurse = User::factory()->nurse()->withPendingPortalCredentialSetup()->create();

        $this->actingAs($nurse)
            ->post(route('account.password.setup.store'), [
                'password' => 'New-Secure-Pass1!',
                'password_confirmation' => 'New-Secure-Pass1!',
                'questions' => [
                    ['question_key' => 'maternal_grandfather', 'answer' => 'Budi'],
                    ['question_key' => 'elementary_school', 'answer' => 'SD 1'],
                    ['question_key' => 'first_pet', 'answer' => 'Mimi'],
                ],
            ])
            ->assertRedirect(route('dashboard'));

        $nurse->refresh();
        $this->assertSame(PasswordCredentialStatus::Active, $nurse->password_credential_status);
        $this->assertSame(3, UserSecurityAnswer::query()->where('user_id', $nurse->id)->count());
    }

    public function test_integration_created_patient_can_complete_initial_password_setup(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)->postJson(route('integration.patients.store'), [
            'name' => 'Tn. Setup Chain',
            'medical_record' => '880010',
            'room_bed' => 'E-01',
            'date_of_birth' => '1990-01-01',
            'gender' => 'M',
            'diagnosis' => 'Observasi',
            'procedure' => 'Tindakan',
        ])->assertCreated();

        $this->post('/logout');

        $this->post('/login', [
            'email' => '880010',
            'password' => 'password',
        ])->assertRedirect(route('account.password.setup', absolute: false));

        $portalUser = auth()->user();
        $this->assertNotNull($portalUser);

        $this->actingAs($portalUser)
            ->post(route('account.password.setup.store'), [
                'password' => 'New-Secure-Pass1!',
                'password_confirmation' => 'New-Secure-Pass1!',
                'questions' => [
                    ['question_key' => 'maternal_grandfather', 'answer' => 'Budi'],
                    ['question_key' => 'elementary_school', 'answer' => 'SD 1'],
                    ['question_key' => 'first_pet', 'answer' => 'Mimi'],
                ],
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertSame(PasswordCredentialStatus::Active, $portalUser->fresh()->password_credential_status);
    }

    public function test_setup_rejects_duplicate_security_questions(): void
    {
        $nurse = User::factory()->nurse()->withPendingPortalCredentialSetup()->create();

        $this->actingAs($nurse)
            ->from(route('account.password.setup'))
            ->post(route('account.password.setup.store'), [
                'password' => 'New-Secure-Pass1!',
                'password_confirmation' => 'New-Secure-Pass1!',
                'questions' => [
                    ['question_key' => 'maternal_grandfather', 'answer' => 'Aa'],
                    ['question_key' => 'maternal_grandfather', 'answer' => 'Bb'],
                    ['question_key' => 'first_pet', 'answer' => 'Cc'],
                ],
            ])
            ->assertRedirect(route('account.password.setup'))
            ->assertSessionHasErrors('questions');
    }

    public function test_setup_page_renders_security_question_options_in_select(): void
    {
        $patient = Patient::factory()->create();
        $portalUser = User::factory()->patient()->forPatient($patient)->withPendingPortalCredentialSetup()->create();

        $this->actingAs($portalUser)
            ->get(route('account.password.setup'))
            ->assertOk()
            ->assertSee('Siapa nama kakek dari ibu Anda?', false)
            ->assertSee('name="questions[0][question_key]"', false)
            ->assertSee('value="maternal_grandfather"', false);
    }
}
