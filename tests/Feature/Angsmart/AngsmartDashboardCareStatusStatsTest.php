<?php

namespace Tests\Feature\Angsmart;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use App\Enums\Angsmart\NursingCareStatus;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use App\Support\Angsmart\AngsmartPatientRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AngsmartDashboardCareStatusStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_stats_and_breakdown_buckets_sum_to_total(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $repository = app(AngsmartPatientRepository::class);
        $stats = $repository->dashboardStats();
        $breakdown = $repository->careStatusBreakdown();

        $this->assertSame($breakdown['total'], $stats['total']);
        $this->assertSame($breakdown['menunggu_tindakan'], $stats['menunggu_tindakan']);
        $this->assertSame($breakdown['dalam_asuhan'], $stats['dalam_asuhan']);
        $this->assertSame($breakdown['tindakan_selesai'], $stats['tindakan_selesai']);

        $sum = $stats['menunggu_tindakan'] + $stats['dalam_asuhan'] + $stats['tindakan_selesai'];
        $this->assertSame($stats['total'], $sum);
        $this->assertCount(3, $breakdown['segments']);
    }

    public function test_care_status_segment_percent_reflects_patient_counts(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        NursingCare::query()->delete();

        $budi = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $budi->load('activeAdmission');

        NursingCare::query()->create([
            'patient_id' => $budi->id,
            'patient_admission_id' => $budi->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Observasi TTV',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::Completed,
        ]);

        $breakdown = app(AngsmartPatientRepository::class)->careStatusBreakdown();

        $this->assertSame(2, $breakdown['total']);
        $this->assertSame(1, $breakdown['menunggu_tindakan']);
        $this->assertSame(1, $breakdown['tindakan_selesai']);

        $menungguSegment = collect($breakdown['segments'])->firstWhere('key', 'menunggu_tindakan');
        $selesaiSegment = collect($breakdown['segments'])->firstWhere('key', 'tindakan_selesai');

        $this->assertNotNull($menungguSegment);
        $this->assertNotNull($selesaiSegment);
        $this->assertSame(50, $menungguSegment['percent']);
        $this->assertSame(50, $selesaiSegment['percent']);
    }

    public function test_patients_with_care_status_excludes_completed_patients_from_menunggu_list(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        NursingCare::query()->delete();

        $budi = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $budi->load('activeAdmission');

        NursingCare::query()->create([
            'patient_id' => $budi->id,
            'patient_admission_id' => $budi->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Observasi TTV',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::Completed,
        ]);

        $repository = app(AngsmartPatientRepository::class);
        $menunggu = $repository->patientsWithCareStatus(NursingCareStatus::MenungguTindakan);

        $this->assertCount(1, $menunggu);
        $this->assertSame('test-pasien-2', $menunggu[0]['slug']);
        $this->assertNotContains('test-pasien-1', array_column($menunggu, 'slug'));
    }

    public function test_dashboard_view_shows_three_care_statuses_not_legacy_legend(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/apps/angsmart')
            ->assertOk()
            ->assertSee('Menunggu Tindakan', false)
            ->assertSee('Dalam Asuhan', false)
            ->assertSee('Tindakan Selesai', false)
            ->assertDontSee('Perlu Handover', false)
            ->assertDontSee('Evaluasi Tertunda', false)
            ->assertDontSee('Rencana Keperawatan Aktif', false);
    }
}
