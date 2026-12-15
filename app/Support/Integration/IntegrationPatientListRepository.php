<?php

namespace App\Support\Integration;

use App\Enums\PasswordCredentialStatus;
use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\User;
use App\Support\Hospital\PatientListPagination;
use App\Support\Surgicare\Patient\GuideProgressRepository;

final class IntegrationPatientListRepository
{
    public function __construct(
        private readonly GuideProgressRepository $guideProgress,
    ) {}

    /**
     * Active patients for the master management UI.
     *
     * @return list<array<string, mixed>>
     */
    public function activePatientsForFrontend(?User $viewer = null): array
    {
        return $this->activePatientsPaginatedForFrontend($viewer, 1, null)['data'];
    }

    /**
     * @return array{data: list<array<string, mixed>>, meta: array{current_page: int, last_page: int, per_page: int, total: int}}
     */
    public function activePatientsPaginatedForFrontend(?User $viewer, int $page, ?string $search): array
    {
        $paginator = PatientListPagination::paginate($this->activePatientsQuery(), $page, $search);

        $data = $paginator->getCollection()
            ->map(fn (Patient $patient): array => $this->mapActivePatient($patient, $viewer))
            ->values()
            ->all();

        return PatientListPagination::envelope($data, $paginator);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function passwordAttentionForFrontend(?User $viewer = null): array
    {
        $statuses = array_map(
            fn (PasswordCredentialStatus $status) => $status->value,
            PasswordCredentialStatus::attentionStatuses(),
        );

        $patients = $this->activePatientsQuery()
            ->whereHas('portalUser', fn ($q) => $q->whereIn('password_credential_status', $statuses))
            ->with('portalUser')
            ->get();

        $rows = [];
        $no = 1;

        foreach ($patients as $patient) {
            $row = PortalCredentialPresenter::attentionRowForPatient($patient, $no, $viewer);

            if ($row !== []) {
                $rows[] = $row;
                $no++;
            }
        }

        return $rows;
    }

    public function passwordAttentionCount(): int
    {
        $statuses = array_map(
            fn (PasswordCredentialStatus $status) => $status->value,
            PasswordCredentialStatus::attentionStatuses(),
        );

        return $this->activePatientsQuery()
            ->whereHas('portalUser', fn ($q) => $q->whereIn('password_credential_status', $statuses))
            ->count();
    }

    private function activePatientsQuery()
    {
        return Patient::query()
            ->with(['activeAdmission', 'guideLogs', 'portalUser'])
            ->where('status', PatientStatus::InPatient)
            ->whereHas('admissions', fn ($q) => $q->where('status', PatientAdmissionStatus::Active))
            ->orderBy('name');
    }

    /**
     * @return array<string, mixed>
     */
    private function mapActivePatient(Patient $patient, ?User $viewer = null): array
    {
        $admission = $patient->activeAdmission;
        $education = $this->educationBadge($patient);
        $credential = $patient->portalUser
            ? PortalCredentialPresenter::forUser($patient->portalUser, $viewer)
            : [
                'portal_user_id' => null,
                'username' => null,
                'password_credential_status' => null,
                'password_credential_label' => '—',
                'password_credential_tone' => 'warning',
                'password_credential_explanation' => null,
                'open_ticket_reference' => null,
                'open_ticket_reason' => null,
                'can_force_password_reset' => false,
                'highlight_key' => $patient->slug,
            ];

        return [
            'id' => $patient->slug,
            'slug' => $patient->slug,
            'admission_id' => $admission?->id,
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            'room_bed' => $patient->room_bed ?? '—',
            'age' => (int) $patient->date_of_birth->age,
            'date_of_birth' => $patient->date_of_birth->format('Y-m-d'),
            'gender' => $patient->gender,
            'diagnosis' => $patient->diagnosis ?? '—',
            'procedure' => $patient->procedure_type ?? '—',
            'phase_status' => $patient->phase_status->value,
            'op_phase_label' => 'Pre-Op',
            'op_phase_tone' => 'info',
            'nursing_status_label' => 'Dalam Asuhan',
            'nursing_status_tone' => 'success',
            'education_status_label' => $education['label'],
            'education_status_tone' => $education['tone'],
            'patient_slug' => $patient->slug,
            ...$credential,
        ];
    }

    /**
     * @return array{label: string, tone: string}
     */
    private function educationBadge(Patient $patient): array
    {
        try {
            $label = $this->guideProgress->guideStatusLabel($patient);

            return [
                'label' => $label,
                'tone' => $this->guideProgress->guideStatusTone($patient),
            ];
        } catch (\Throwable) {
            return ['label' => 'Belum ada data', 'tone' => 'warning'];
        }
    }

    /**
     * @return array{op_phase_label: string, op_phase_tone: string, nursing_status_label: string, nursing_status_tone: string, education_status_label: string, education_status_tone: string}
     */
    public static function emptyModuleBadges(): array
    {
        return IntegrationPatientDemoData::emptyModuleBadges();
    }
}
