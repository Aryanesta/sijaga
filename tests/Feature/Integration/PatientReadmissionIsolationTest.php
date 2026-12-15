<?php

namespace Tests\Feature\Integration;

use App\Actions\Integration\Patient\DischargePatientAdmissionAction;
use App\Actions\Integration\Patient\ReadmitPatientAction;
use App\Enums\Surgicare\GuideType;
use App\Models\Patient;
use App\Models\User;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PatientReadmissionIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    #[Test]
    public function readmission_starts_fresh_guide_progress_for_new_episode(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);

        $progressRepository = app(GuideProgressRepository::class);
        $preLog = $patient->guideLogFor(GuideType::PreOp);
        $preLog->checklist_status = 'COMPLETED';
        $preLog->checklist_completed_at = now();
        $preLog->save();

        app(DischargePatientAdmissionAction::class)->handle($patient);
        $patient->refresh();

        app(ReadmitPatientAction::class)->handle($patient);
        $patient->refresh()->load('activeAdmission');

        $progress = $progressRepository->get($patient);

        $this->assertNull($progress['pre_op_completed_at']);
        $this->assertSame(
            'NOT_STARTED',
            $patient->guideLogFor(GuideType::PreOp)->checklist_status,
        );
    }
}
