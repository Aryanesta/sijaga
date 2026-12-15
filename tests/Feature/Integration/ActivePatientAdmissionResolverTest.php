<?php

namespace Tests\Feature\Integration;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientStatus;
use App\Exceptions\Integration\NoActivePatientAdmissionException;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\User;
use App\Support\Integration\ActivePatientAdmissionResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ActivePatientAdmissionResolverTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function resolver_returns_active_admission_id(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);
        $admissionId = PatientAdmission::query()
            ->where('patient_id', $patient->id)
            ->where('status', PatientAdmissionStatus::Active)
            ->value('id');

        $resolved = app(ActivePatientAdmissionResolver::class)->resolveIdForPatient($patient->id);

        $this->assertSame((int) $admissionId, $resolved);
    }

    #[Test]
    public function resolver_throws_when_no_active_admission(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create([
            'created_by' => $nurse->id,
            'status' => PatientStatus::Discharged,
        ]);

        PatientAdmission::query()
            ->where('patient_id', $patient->id)
            ->update(['status' => PatientAdmissionStatus::Closed, 'closed_at' => now()]);

        $this->expectException(NoActivePatientAdmissionException::class);

        app(ActivePatientAdmissionResolver::class)->resolveForPatient($patient->fresh());
    }
}
