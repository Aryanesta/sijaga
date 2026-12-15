<?php

namespace Tests\Feature\Integration;

use App\Enums\PatientAdmissionStatus;
use App\Exceptions\Integration\ClosedPatientAdmissionException;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\User;
use App\Support\Integration\ActivePatientAdmissionResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ClosedAdmissionWriteGuardTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function resolver_rejects_writes_on_closed_admission(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->discharged()->create(['created_by' => $nurse->id]);

        $closedAdmission = PatientAdmission::query()
            ->where('patient_id', $patient->id)
            ->where('status', PatientAdmissionStatus::Closed)
            ->firstOrFail();

        $resolver = app(ActivePatientAdmissionResolver::class);

        $this->expectException(ClosedPatientAdmissionException::class);
        $resolver->ensureAdmissionAcceptsWrites($closedAdmission);
    }

    #[Test]
    public function resolver_allows_writes_on_active_admission(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);

        $admission = app(ActivePatientAdmissionResolver::class)->resolveForPatient($patient);

        app(ActivePatientAdmissionResolver::class)->ensureAdmissionAcceptsWrites($admission);

        $this->assertTrue($admission->status === PatientAdmissionStatus::Active);
    }
}
