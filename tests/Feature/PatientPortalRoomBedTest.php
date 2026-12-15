<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Support\Ansafe\AnsafePatientPresenter;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PatientPortalRoomBedTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function portal_context_parses_room_and_bed_from_slash_format(): void
    {
        $patient = Patient::factory()->create([
            'room_bed' => '104/2',
        ]);

        $context = $patient->toPortalContext();

        $this->assertSame('104', $context['room']);
        $this->assertSame('2', $context['bed']);
        $this->assertSame('104', $patient->portalRoomBed()['room']);
        $this->assertSame('2', $patient->portalRoomBed()['bed']);
    }

    #[Test]
    public function for_patient_portal_uses_same_room_bed_as_portal_context(): void
    {
        $patient = Patient::factory()->create([
            'room_bed' => '104/2',
        ]);

        $portal = AnsafePatientPresenter::forPatientPortal($patient);
        $context = $patient->toPortalContext();

        $this->assertSame($context['room'], $portal['room']);
        $this->assertSame($context['bed'], $portal['bed']);
    }

    #[Test]
    public function portal_room_bed_prefers_active_admission_over_patient_column(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');
        $admission = $patient->activeAdmission;
        $this->assertNotNull($admission);

        $patient->update(['room_bed' => 'OLD/99']);
        $admission->update(['room_bed' => '201/5']);

        $patient->refresh();
        $patient->load('activeAdmission');

        $roomBed = $patient->portalRoomBed();

        $this->assertSame('201', $roomBed['room']);
        $this->assertSame('5', $roomBed['bed']);
    }
}
