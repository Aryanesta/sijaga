<?php

namespace App\Actions\Integration\Patient;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Enums\Surgicare\GuideType;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class StorePatientWithAdmissionAction
{
    /**
     * Create a patient identity row and an active admission episode with snapshot fields.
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
    public function handle(array $data, User $createdBy): Patient
    {
        return DB::transaction(function () use ($data, $createdBy): Patient {
            $slug = Str::slug($data['name']).'-'.Str::lower(Str::random(6));

            $patient = Patient::query()->create([
                'slug' => $slug,
                'medical_record_no' => $data['medical_record_no'],
                'name' => $data['name'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'room_bed' => $data['room_bed'],
                'diagnosis' => $data['diagnosis'],
                'procedure_type' => $data['procedure_type'],
                'phase_status' => PatientCarePhase::InpatientCare,
                'status' => PatientStatus::InPatient,
                'created_by' => $createdBy->id,
            ]);

            $admission = PatientAdmission::query()->create([
                'patient_id' => $patient->id,
                'status' => PatientAdmissionStatus::Active,
                'admitted_at' => now(),
                'room_bed' => $data['room_bed'],
                'diagnosis' => $data['diagnosis'],
                'procedure_type' => $data['procedure_type'],
            ]);

            foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
                $patient->guideLogs()->create([
                    'patient_admission_id' => $admission->id,
                    'guide_type' => $guideType->value,
                    'checklist_status' => 'NOT_STARTED',
                ]);
            }

            app(ProvisionPatientPortalUserAction::class)->handle($patient);

            return $patient->load('activeAdmission');
        });
    }
}
