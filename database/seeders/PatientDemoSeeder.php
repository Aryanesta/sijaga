<?php

namespace Database\Seeders;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class PatientDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $nurseId = User::query()->where('email', 'nurse@rumahsakit.com')->value('id');

        if ($nurseId === null) {
            $roleId = Role::query()->where('role_name', 'Nurse')->value('id');
            $nurseId = User::factory()->create([
                'email' => 'nurse@rumahsakit.com',
                'username' => 'nurse',
                'role_id' => $roleId,
                'password' => Hash::make('password'),
            ])->id;
        }

        $patientRoleId = Role::query()->where('role_name', 'Patient')->value('id');

        foreach (DemoPatientRegistry::rows() as $row) {
            $patient = Patient::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'medical_record_no' => $row['medical_record'],
                    'name' => $row['name'],
                    'date_of_birth' => $row['date_of_birth'],
                    'gender' => $row['gender'],
                    'room_bed' => $row['room_bed'],
                    'diagnosis' => $row['diagnosis'],
                    'procedure_type' => $row['procedure_type'],
                    'phase_status' => PatientCarePhase::InpatientCare,
                    'status' => PatientStatus::InPatient,
                    'created_by' => $nurseId,
                ],
            );

            $admission = PatientAdmission::query()->firstOrCreate(
                [
                    'patient_id' => $patient->id,
                    'status' => PatientAdmissionStatus::Active,
                ],
                [
                    'admitted_at' => now(),
                    'room_bed' => $patient->room_bed,
                    'diagnosis' => $patient->diagnosis,
                    'procedure_type' => $patient->procedure_type,
                ],
            );

            foreach (['PRE_OP', 'POST_OP', 'FAMILY'] as $guideType) {
                $patient->guideLogs()->firstOrCreate(
                    [
                        'guide_type' => $guideType,
                        'patient_admission_id' => $admission->id,
                    ],
                    ['checklist_status' => 'NOT_STARTED'],
                );
            }

            if ($patientRoleId !== null) {
                User::query()->where('email', $row['portal_user_email'])->update([
                    'patient_id' => $patient->id,
                    'role_id' => $patientRoleId,
                ]);
            }
        }
    }
}
