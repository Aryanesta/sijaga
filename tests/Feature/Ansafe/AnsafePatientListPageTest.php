<?php

namespace Tests\Feature\Ansafe;

use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnsafePatientListPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_list_page_shows_seeded_demo_patients(): void
    {
        $this->seed([
            AngsmartAnsafePatientSeeder::class,
        ]);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/ansafe/patients')
            ->assertOk()
            ->assertSee('TEST_PASIEN_1', false)
            ->assertSee('TEST_PASIEN_2', false)
            ->assertSee('M21 21l-6-6', false)
            ->assertSee('z-10', false)
            ->assertSee('value="A-12"', false)
            ->assertSee('value="B-08"', false)
            ->assertDontSee('value="Angsoka 1"', false);
    }
}
