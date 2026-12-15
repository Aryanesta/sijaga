<?php

namespace App\Actions\Integration\Patient;

use App\Enums\PasswordCredentialStatus;
use App\Exceptions\Integration\PatientPortalUsernameTakenException;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;

final class ProvisionPatientPortalUserAction
{
    /**
     * Create (or return) a portal login user for the patient (username = No. RM).
     *
     * @throws PatientPortalUsernameTakenException when the medical record number is already a username for another user
     */
    public function handle(Patient $patient): User
    {
        $existing = User::query()->where('patient_id', $patient->id)->first();

        if ($existing !== null) {
            return $existing;
        }

        $username = $patient->medical_record_no;

        $usernameTaken = User::query()
            ->where('username', $username)
            ->exists();

        if ($usernameTaken) {
            throw new PatientPortalUsernameTakenException($username);
        }

        return User::query()->create([
            'name' => $patient->name,
            'username' => $username,
            'email' => $this->emailForMedicalRecord($username),
            'email_verified_at' => now(),
            'password' => 'password',
            'role_id' => $this->patientRoleId(),
            'patient_id' => $patient->id,
            'is_active' => true,
            'password_credential_status' => PasswordCredentialStatus::PendingSetup,
        ]);
    }

    public function emailForMedicalRecord(string $medicalRecordNo): string
    {
        $safe = preg_replace('/[^a-zA-Z0-9._-]/', '-', $medicalRecordNo) ?? $medicalRecordNo;

        return 'mr-'.$safe.'@patient.local';
    }

    private function patientRoleId(): int
    {
        $id = Role::query()->where('role_name', 'Patient')->value('id');

        if ($id !== null) {
            return (int) $id;
        }

        $definition = collect(RoleSeeder::definitions())->firstWhere('role_name', 'Patient');

        return (int) Role::query()->create([
            'role_name' => 'Patient',
            'description' => $definition['description'] ?? null,
        ])->id;
    }
}
