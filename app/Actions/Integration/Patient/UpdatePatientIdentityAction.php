<?php

namespace App\Actions\Integration\Patient;

use App\Enums\PatientAdmissionStatus;
use App\Exceptions\Integration\PatientPortalUsernameTakenException;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class UpdatePatientIdentityAction
{
    /**
     * Update master patient identity and refresh the active admission snapshot.
     *
     * @param  array{
     *     name: string,
     *     medical_record_no: string,
     *     room_bed: string,
     *     date_of_birth: string,
     *     gender: string,
     *     diagnosis: string,
     *     procedure_type: string
     * }  $data
     *
     * @throws \Throwable
     */
    public function handle(Patient $patient, array $data): Patient
    {
        return DB::transaction(function () use ($patient, $data): Patient {
            $previousMedicalRecord = $patient->medical_record_no;

            $patient->update([
                'name' => $data['name'],
                'medical_record_no' => $data['medical_record_no'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'room_bed' => $data['room_bed'],
                'diagnosis' => $data['diagnosis'],
                'procedure_type' => $data['procedure_type'],
            ]);

            PatientAdmission::query()
                ->where('patient_id', $patient->id)
                ->where('status', PatientAdmissionStatus::Active)
                ->update([
                    'room_bed' => $data['room_bed'],
                    'diagnosis' => $data['diagnosis'],
                    'procedure_type' => $data['procedure_type'],
                ]);

            if ($data['medical_record_no'] !== $previousMedicalRecord) {
                $usernameTaken = User::query()
                    ->where('username', $data['medical_record_no'])
                    ->where(function ($query) use ($patient): void {
                        $query->whereNull('patient_id')
                            ->orWhere('patient_id', '!=', $patient->id);
                    })
                    ->exists();

                if ($usernameTaken) {
                    throw new PatientPortalUsernameTakenException($data['medical_record_no']);
                }

                $provision = app(ProvisionPatientPortalUserAction::class);

                User::query()
                    ->where('patient_id', $patient->id)
                    ->update([
                        'username' => $data['medical_record_no'],
                        'email' => $provision->emailForMedicalRecord($data['medical_record_no']),
                    ]);
            }

            return $patient->fresh(['activeAdmission']);
        });
    }
}
