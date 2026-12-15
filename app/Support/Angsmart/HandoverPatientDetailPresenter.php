<?php

namespace App\Support\Angsmart;

use App\Models\NursingCare;
use App\Models\Patient;

final class HandoverPatientDetailPresenter
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public function detailsBySlug(): array
    {
        $details = [];

        foreach (app(AngsmartPatientRepository::class)->patientsForFrontend() as $patientRow) {
            $slug = $patientRow['slug'];
            $model = Patient::query()->with('activeAdmission')->where('slug', $slug)->first();
            if ($model === null) {
                continue;
            }

            $details[$slug] = $this->forPatient($model, $patientRow);
        }

        return $details;
    }

    /**
     * @param  array<string, mixed>  $patientRow
     * @return array<string, mixed>
     */
    public function forPatient(Patient $model, array $patientRow): array
    {
        $admissionId = $model->activeAdmission?->id;

        $latestCareQuery = NursingCare::query()
            ->where('patient_id', $model->id)
            ->orderByDesc('created_at');

        if ($admissionId !== null) {
            $latestCareQuery->where('patient_admission_id', $admissionId);
        }

        $latestCare = $latestCareQuery->first();

        $summary = [];
        if ($latestCare !== null) {
            $summary[] = 'Tindakan terakhir: '.$latestCare->care_actions;
        }
        if ($summary === []) {
            $summary = ['Belum ada ringkasan asuhan pada episode ini.'];
        }

        $clinical = app(AngsmartPatientRepository::class)->episodeClinicalFields($model);

        return [
            'diagnosis' => $clinical['diagnosis'],
            'procedure' => $clinical['procedure'],
            'care_phase_label' => $clinical['care_phase_label'],
            'summary' => $summary,
        ];
    }
}
