<?php

namespace Tests\Feature\Angsmart;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_handover_page_shows_db_report_after_store(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($nurse)->post(route('apps.angsmart.handover.store'), [
            'patient_slug' => $patient->slug,
            'shift' => 'pagi',
            'outgoing_nurse' => 'Ns. A',
            'incoming_nurse' => 'Ns. B',
            'report_content' => 'TTV stabil untuk uji handover.',
        ]);

        $this->actingAs($nurse)
            ->get(route('apps.angsmart.handover.index'))
            ->assertOk()
            ->assertSee('TTV stabil untuk uji handover.', false)
            ->assertSee('Ns. A', false);
    }

    public function test_handover_tab_without_patient_shows_placeholder(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get(route('apps.angsmart.handover.index', ['tab' => 'handover']))
            ->assertOk()
            ->assertSee('Belum ada pasien dipilih', false);
    }

    public function test_handover_tab_shows_patient_clinical_data_from_database(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get(route('apps.angsmart.handover.index', [
                'tab' => 'handover',
                'patient' => 'test-pasien-1',
            ]))
            ->assertOk()
            ->assertSee('Appendisitis akut', false)
            ->assertSee('Laparatomi', false)
            ->assertDontSee('DPJP', false)
            ->assertDontSee('Alergi', false);
    }

    public function test_handover_drawer_lists_registered_nurses(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurseA = User::factory()->nurse()->create(['name' => 'Perawat Alpha']);
        User::factory()->nurse()->create(['name' => 'Perawat Beta']);

        $this->actingAs($nurseA)
            ->get(route('apps.angsmart.handover.index'))
            ->assertOk()
            ->assertSee('Pilih perawat penerima', false)
            ->assertSee('Perawat Beta', false);
    }
}
