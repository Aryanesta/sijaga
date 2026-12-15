<?php

namespace Tests\Feature\Hospital;

use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\User;
use App\Support\Integration\IntegrationPatientListRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivePatientListPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_integration_active_patients_endpoint_returns_paginated_envelope(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();

        $response = $this->actingAs($nurse)->getJson(route('integration.patients.data.active', [
            'page' => 1,
            'q' => '',
        ]));

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $this->assertIsArray($response->json('data'));
        $this->assertGreaterThan(0, $response->json('meta.total'));
    }

    public function test_repository_search_narrows_active_patient_page(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $target = Patient::query()->where('status', PatientStatus::InPatient)->orderBy('name')->first();
        $this->assertNotNull($target);

        $repository = app(IntegrationPatientListRepository::class);
        $envelope = $repository->activePatientsPaginatedForFrontend(null, 1, $target->name);

        $this->assertSame(1, $envelope['meta']['total']);
        $this->assertSame($target->slug, $envelope['data'][0]['slug']);
    }
}
