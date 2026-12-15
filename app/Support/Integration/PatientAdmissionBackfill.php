<?php

namespace App\Support\Integration;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class PatientAdmissionBackfill
{
    public static function run(): void
    {
        Patient::query()->orderBy('id')->each(function (Patient $patient): void {
            $existing = PatientAdmission::query()
                ->where('patient_id', $patient->id)
                ->exists();

            if ($existing) {
                return;
            }

            $isDischarged = $patient->phase_status === PatientCarePhase::Discharged
                || $patient->status === PatientStatus::Discharged;

            $admittedAt = $patient->created_at ?? Carbon::now();

            $admission = PatientAdmission::query()->create([
                'patient_id' => $patient->id,
                'status' => $isDischarged ? PatientAdmissionStatus::Closed : PatientAdmissionStatus::Active,
                'admitted_at' => $admittedAt,
                'closed_at' => $isDischarged ? ($patient->updated_at ?? Carbon::now()) : null,
                'room_bed' => $patient->room_bed,
                'diagnosis' => $patient->diagnosis,
                'procedure_type' => $patient->procedure_type,
            ]);

            self::assignAdmissionIdToChildRows($patient->id, $admission->id);
        });
    }

    public static function assignAdmissionIdToChildRows(int $patientId, int $admissionId): void
    {
        $tables = [
            'patient_guide_logs',
            'patient_family_question_notes',
            'patient_guide_quiz_attempts',
            'family_support_checklist_answers',
            'preop_verifications',
            'postop_verifications',
            'nursing_cares',
            'shift_reports',
        ];

        foreach ($tables as $table) {
            if (! DB::getSchemaBuilder()->hasTable($table)) {
                continue;
            }

            if (! DB::getSchemaBuilder()->hasColumn($table, 'patient_admission_id')) {
                continue;
            }

            DB::table($table)
                ->where('patient_id', $patientId)
                ->whereNull('patient_admission_id')
                ->update(['patient_admission_id' => $admissionId]);
        }
    }
}
