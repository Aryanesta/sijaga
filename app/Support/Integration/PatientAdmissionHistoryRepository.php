<?php

namespace App\Support\Integration;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;

final class PatientAdmissionHistoryRepository
{
    /**
     * Closed admissions for the global medical log tab.
     *
     * @return list<array<string, mixed>>
     */
    public function closedAdmissionsForFrontend(): array
    {
        return PatientAdmission::query()
            ->with('patient')
            ->closed()
            ->orderByDesc('closed_at')
            ->get()
            ->map(fn (PatientAdmission $admission): array => $this->mapEpisode($admission))
            ->values()
            ->all();
    }

    /**
     * Closed admissions for a single patient.
     *
     * @return list<array<string, mixed>>
     */
    public function closedAdmissionsForPatient(Patient $patient): array
    {
        return PatientAdmission::query()
            ->where('patient_id', $patient->id)
            ->closed()
            ->orderByDesc('closed_at')
            ->get()
            ->map(fn (PatientAdmission $admission): array => $this->mapEpisode($admission))
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function readmissionCandidatesForFrontend(): array
    {
        return Patient::query()
            ->where('status', PatientStatus::Discharged)
            ->whereDoesntHave('admissions', fn ($q) => $q->where('status', PatientAdmissionStatus::Active))
            ->orderBy('name')
            ->get()
            ->map(fn (Patient $patient): array => [
                'slug' => $patient->slug,
                'name' => $patient->name,
                'medical_record' => $patient->medical_record_no,
                'room_bed' => $patient->room_bed ?? '—',
                'age' => (int) $patient->date_of_birth->age,
                'date_of_birth' => $patient->date_of_birth->format('Y-m-d'),
                'gender' => $patient->gender,
                'diagnosis' => $patient->diagnosis ?? '—',
                'procedure' => $patient->procedure_type ?? '—',
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function mapEpisode(PatientAdmission $admission): array
    {
        $patient = $admission->patient;

        return [
            'admission_id' => (string) $admission->id,
            'patient_slug' => $patient?->slug,
            'patient_name' => $patient?->name ?? '—',
            'medical_record' => $patient?->medical_record_no ?? '—',
            'room_bed' => $admission->room_bed ?? '—',
            'diagnosis' => $admission->diagnosis ?? '—',
            'procedure' => $admission->procedure_type ?? '—',
            'admitted_at' => $admission->admitted_at?->format('Y-m-d'),
            'closed_at' => $admission->closed_at?->format('Y-m-d'),
            'episode_status_label' => PatientAdmissionStatus::Closed->label(),
        ];
    }
}
