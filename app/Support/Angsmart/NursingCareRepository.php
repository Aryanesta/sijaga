<?php

namespace App\Support\Angsmart;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use App\Enums\Angsmart\NursingActionStatus;
use App\Enums\Angsmart\NursingCareStatus;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use App\Support\Audit\AuditLogger;
use App\Support\Hospital\ActivePatientListRepository;
use App\Support\Integration\ActivePatientAdmissionResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class NursingCareRepository
{
    public function __construct(
        private readonly ActivePatientAdmissionResolver $admissions,
        private readonly ActivePatientListRepository $activePatients,
    ) {}

    public function store(Patient $patient, User $nurse, array $data): NursingCare
    {
        $admission = $this->admissions->resolveForPatient($patient);
        $this->admissions->ensureAdmissionAcceptsWrites($admission);

        $careActions = trim($data['care_actions']);
        $payload = [
            'nurse_id' => $nurse->id,
            'shift' => DbShift::fromFrontend($data['shift']),
            'care_status' => DbNursingCareStatus::fromFrontendStatus($data['status']),
            'notes' => $data['notes'] ?? null,
        ];

        $existing = NursingCare::query()
            ->where('patient_id', $patient->id)
            ->where('patient_admission_id', $admission->id)
            ->where('care_actions', $careActions)
            ->first();

        if ($existing !== null) {
            $existing->update($payload);
            AuditLogger::log($nurse, 'updated', 'nursing_cares', $existing->id, $patient->id);

            return $existing->refresh();
        }

        $care = NursingCare::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $admission->id,
            'care_actions' => $careActions,
            ...$payload,
        ]);

        AuditLogger::log($nurse, 'created', 'nursing_cares', $care->id, $patient->id);

        return $care;
    }

    public function destroyForPatient(Patient $patient, NursingCare $nursingCare, User $actor): void
    {
        if ($nursingCare->patient_id !== $patient->id) {
            abort(404);
        }

        $admission = $this->admissions->resolveForPatient($patient);
        $this->admissions->ensureAdmissionAcceptsWrites($admission);

        if ($nursingCare->patient_admission_id !== $admission->id) {
            abort(404);
        }

        $careId = $nursingCare->id;
        $nursingCare->delete();

        AuditLogger::log($actor, 'deleted', 'nursing_cares', $careId, $patient->id);
    }

    public function updateStatusForPatient(
        Patient $patient,
        NursingCare $nursingCare,
        User $nurse,
        string $frontendStatus,
    ): NursingCare {
        if ($nursingCare->patient_id !== $patient->id) {
            abort(404);
        }

        $admission = $this->admissions->resolveForPatient($patient);
        $this->admissions->ensureAdmissionAcceptsWrites($admission);

        if ($nursingCare->patient_admission_id !== $admission->id) {
            abort(404);
        }

        $nursingCare->update([
            'care_status' => DbNursingCareStatus::fromFrontendStatus($frontendStatus),
            'nurse_id' => $nurse->id,
        ]);

        AuditLogger::log($nurse, 'updated', 'nursing_cares', $nursingCare->id, $patient->id);

        return $nursingCare->refresh();
    }

    /**
     * @return array{id: string, name: string, status: string}
     */
    public function toFrontendAction(NursingCare $care): array
    {
        return [
            'id' => (string) $care->id,
            'name' => $care->care_actions,
            'status' => $this->mapCareStatusToAction($care->care_status)->value,
        ];
    }

    /**
     * @return list<array{id: string, name: string, status: string}>
     */
    public function actionsForPatientJson(Patient $patient): array
    {
        return array_map(
            fn (array $action): array => [
                'id' => $action['id'],
                'name' => $action['name'],
                'status' => $action['status']->value,
            ],
            $this->actionsForPatient($patient),
        );
    }

    /**
     * @return list<array{recorded_at: string, action: string, shift: string, status: NursingActionStatus}>
     */
    public function monitoringRowsForPatient(Patient $patient, int $limit = 20): array
    {
        return $this->careRowsQuery($patient)
            ->with('nurse')
            ->limit($limit)
            ->get()
            ->map(fn (NursingCare $care): array => $this->mapCareRow($care))
            ->all();
    }

    /**
     * @return list<array{recorded_at: string, action: string, shift: string, status: NursingActionStatus, nurse_name: string, notes: ?string}>
     */
    public function historyRowsForPatient(Patient $patient, int $limit = 30): array
    {
        return $this->careRowsQuery($patient)
            ->with('nurse')
            ->limit($limit)
            ->get()
            ->map(function (NursingCare $care): array {
                $row = $this->mapCareRow($care);
                $row['nurse_name'] = $care->nurse?->name ?? '—';
                $row['notes'] = $care->notes;

                return $row;
            })
            ->all();
    }

    /**
     * @return list<array{id: string, name: string, status: NursingActionStatus}>
     */
    public function actionsForPatient(Patient $patient): array
    {
        if ($patient->relationLoaded('nursingCares')) {
            return $this->groupedActionsFromCares($patient->nursingCares);
        }

        return $this->groupedActionsFromCares($this->careRowsQuery($patient)->get());
    }

    public function patientCareStatus(Patient $patient): NursingCareStatus
    {
        $actions = $this->actionsForPatient($patient);

        return NursingCareStatus::fromActionStatuses(
            array_map(static fn (array $action): NursingActionStatus => $action['status'], $actions),
        );
    }

    /**
     * @param  Collection<int, NursingCare>  $cares
     * @return list<array{id: string, name: string, status: NursingActionStatus}>
     */
    public function groupedActionsFromCares(Collection $cares): array
    {
        return $cares
            ->groupBy(fn (NursingCare $care): string => $care->care_actions)
            ->map(function ($group): array {
                $care = $group->sortByDesc(fn (NursingCare $row) => $row->updated_at ?? $row->created_at)->first();

                return [
                    'id' => (string) $care->id,
                    'name' => $care->care_actions,
                    'status' => $this->mapCareStatusToAction($care->care_status),
                ];
            })
            ->values()
            ->all();
    }

    private function mapCareStatusToAction(DbNursingCareStatus $status): NursingActionStatus
    {
        return match ($status) {
            DbNursingCareStatus::Completed => NursingActionStatus::Selesai,
            DbNursingCareStatus::AwaitingAction => NursingActionStatus::Belum,
            default => NursingActionStatus::DalamProses,
        };
    }

    /**
     * @return Builder<NursingCare>
     */
    private function careRowsQuery(Patient $patient): Builder
    {
        $admissionId = $patient->activeAdmission?->id;

        $query = NursingCare::query()
            ->where('patient_id', $patient->id)
            ->orderByDesc('created_at');

        if ($admissionId !== null) {
            $query->where('patient_admission_id', $admissionId);
        }

        return $query;
    }

    /**
     * @return array{recorded_at: string, action: string, shift: string, status: NursingActionStatus}
     */
    private function mapCareRow(NursingCare $care): array
    {
        return [
            'recorded_at' => $care->created_at->timezone(config('app.timezone'))->format('d M Y H:i'),
            'action' => $care->care_actions,
            'shift' => $care->shift->toFrontend(),
            'status' => $this->mapCareStatusToAction($care->care_status),
        ];
    }
}
