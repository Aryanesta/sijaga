<?php

namespace App\Support\Surgicare;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Enums\Surgicare\GuideType;
use App\Models\Patient;
use App\Support\Ansafe\AnsafePatientPresenter;
use App\Support\Hospital\PatientListPagination;
use App\Support\Hospital\SharedPatientCarePhase;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class SurgicarePatientListRepository
{
    public function __construct(
        private readonly GuideProgressRepository $guideProgress,
    ) {}

    /**
     * Rows for the Surgicare nurse patient list (read-only Master Data + module badges).
     *
     * @return list<array<string, mixed>>
     */
    public function forFrontend(): array
    {
        return $this->paginatedForFrontend(1, null, 'Semua Status')['data'];
    }

    /**
     * @return array{data: list<array<string, mixed>>, meta: array{current_page: int, last_page: int, per_page: int, total: int}}
     */
    public function paginatedForFrontend(int $page, ?string $search, string $phaseLabel = 'Semua Status'): array
    {
        $query = $this->frontendPatientsQuery();

        if ($phaseLabel !== 'Semua Status' && $phaseLabel !== '') {
            foreach (PatientCarePhase::cases() as $phase) {
                if ($phase->label() === $phaseLabel) {
                    $query->where('phase_status', $phase);
                    break;
                }
            }
        }

        $paginator = PatientListPagination::paginate($query, $page, $search);

        $data = $paginator->getCollection()
            ->map(fn (Patient $patient): array => $this->mapPatient($patient))
            ->values()
            ->all();

        return PatientListPagination::envelope($data, $paginator);
    }

    /**
     * @return Builder<Patient>
     */
    private function frontendPatientsQuery(): Builder
    {
        return Patient::query()
            ->with(['guideLogs', 'activeAdmission'])
            ->where('status', PatientStatus::InPatient)
            ->whereHas(
                'admissions',
                fn ($query) => $query->where('status', PatientAdmissionStatus::Active),
            )
            ->orderBy('name');
    }

    /**
     * @return list<string>
     */
    public function phaseFilterOptions(): array
    {
        return SharedPatientCarePhase::filterOptionsForList();
    }

    /**
     * Row shape for the Surgicare nurse dashboard incomplete-guide table.
     *
     * @return array{
     *     name: string,
     *     medical_record: string,
     *     procedure: string,
     *     care_phase_label: string,
     *     status_label: string,
     *     status_tone: string,
     *     room: string,
     *     bed: string,
     *     room_bed: string,
     *     guide_warning: string|null
     * }
     */
    public function dashboardRow(Patient $patient): array
    {
        [$statusLabel, $statusTone] = $this->clinicalChecklistBadge($patient);
        $guideFields = $this->guideFields($patient);

        return [
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            ...$this->roomBedFields($patient),
            'procedure' => $patient->procedure_type ?? '—',
            'care_phase_label' => $patient->phase_status->label(),
            'status_label' => $statusLabel,
            'status_tone' => $statusTone,
            'guide_warning' => $guideFields['guide_warning'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapPatient(Patient $patient): array
    {
        [$clinicalStatus, $clinicalTone] = $this->clinicalChecklistBadge($patient);
        $guideFields = $this->guideFields($patient);

        return [
            'slug' => $patient->slug,
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            ...$this->roomBedFields($patient),
            'age' => (int) $patient->date_of_birth->age,
            'diagnosis' => $patient->diagnosis ?? '—',
            'procedure' => $patient->procedure_type ?? '—',
            'care_phase' => $patient->phase_status->value,
            'care_phase_label' => $patient->phase_status->label(),
            'checklist_status' => $clinicalStatus,
            'checklist_status_tone' => $clinicalTone,
            ...$guideFields,
        ];
    }

    /**
     * @return array{room: string, bed: string, room_bed: string}
     */
    private function roomBedFields(Patient $patient): array
    {
        $roomBed = $patient->portalRoomBed();

        return [
            'room' => $roomBed['room'],
            'bed' => $roomBed['bed'],
            'room_bed' => AnsafePatientPresenter::formatRoomBedDisplay($roomBed['room'], $roomBed['bed']),
        ];
    }

    /**
     * @return array{guide_status: string, guide_status_tone: string, guide_warning: string|null}
     */
    private function guideFields(Patient $patient): array
    {
        try {
            return [
                'guide_status' => $this->guideProgress->guideStatusLabel($patient),
                'guide_status_tone' => $this->guideProgress->guideStatusTone($patient),
                'guide_warning' => $this->guideProgress->warningLevel($patient),
            ];
        } catch (ModelNotFoundException) {
            return [
                'guide_status' => 'Belum selesai',
                'guide_status_tone' => 'warning',
                'guide_warning' => null,
            ];
        }
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function clinicalChecklistBadge(Patient $patient): array
    {
        if ($patient->phase_status === PatientCarePhase::Discharged) {
            return ['Checklist Selesai', 'success'];
        }

        $admissionId = $patient->activeAdmission?->id;

        $preLog = $patient->guideLogs
            ->first(function ($log) use ($admissionId): bool {
                if ($admissionId !== null && $log->patient_admission_id !== $admissionId) {
                    return false;
                }

                return $log->guide_type === GuideType::PreOp
                    || $log->guide_type?->value === GuideType::PreOp->value;
            });

        if ($preLog === null || $preLog->checklist_status !== 'COMPLETED') {
            return ['Belum Checklist', 'warning'];
        }

        return ['Dalam Observasi', 'info'];
    }
}
