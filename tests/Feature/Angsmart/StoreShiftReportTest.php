<?php

namespace Tests\Feature\Angsmart;

use App\Models\Patient;
use App\Models\ShiftReport;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreShiftReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_store_shift_report_with_admission_and_nurse_fields(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');

        $this->actingAs($nurse)
            ->post(route('apps.angsmart.handover.store'), [
                'patient_slug' => $patient->slug,
                'shift' => 'pagi',
                'outgoing_nurse' => 'Ns. Out',
                'incoming_nurse' => 'Ns. In',
                'report_content' => 'Kondisi stabil.',
            ])
            ->assertRedirect(route('apps.angsmart.handover.index', ['patient' => $patient->slug]))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('shift_reports', [
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'outgoing_nurse' => 'Ns. Out',
            'incoming_nurse' => 'Ns. In',
            'is_locked' => true,
        ]);
    }

    public function test_second_report_links_previous_report_for_same_admission(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');

        $this->actingAs($nurse)->post(route('apps.angsmart.handover.store'), [
            'patient_slug' => $patient->slug,
            'shift' => 'pagi',
            'report_content' => 'Pertama',
        ]);

        $this->actingAs($nurse)->post(route('apps.angsmart.handover.store'), [
            'patient_slug' => $patient->slug,
            'shift' => 'siang',
            'report_content' => 'Kedua',
        ]);

        $latest = ShiftReport::query()->where('patient_id', $patient->id)->orderByDesc('id')->first();
        $this->assertNotNull($latest?->previous_report_id);
    }
}
