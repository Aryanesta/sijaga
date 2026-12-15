<?php

namespace App\Support\Hospital;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientStatus;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;

final class ActivePatientListRepository
{
    /**
     * @return Builder<Patient>
     */
    public function activePatientsQuery(): Builder
    {
        return Patient::query()
            ->where('status', PatientStatus::InPatient)
            ->whereHas(
                'admissions',
                fn (Builder $query): Builder => $query->where('status', PatientAdmissionStatus::Active),
            )
            ->orderBy('name');
    }

    /**
     * @return list<Patient>
     */
    public function activePatients(): array
    {
        return $this->activePatientsQuery()->get()->all();
    }
}
