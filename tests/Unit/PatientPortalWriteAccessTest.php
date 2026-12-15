<?php

namespace Tests\Unit;

use App\Models\Patient;
use App\Models\User;
use App\Support\Hospital\PatientPortalWriteAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PatientPortalWriteAccessTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function discharged_patient_cannot_write(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->discharged()->create(['created_by' => $nurse->id]);

        $this->assertFalse(PatientPortalWriteAccess::canWrite($patient));
    }

    #[Test]
    public function in_patient_with_active_admission_can_write(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);

        $this->assertTrue(PatientPortalWriteAccess::canWrite($patient));
    }
}
