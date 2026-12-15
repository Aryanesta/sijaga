<?php

namespace App\Http\Controllers\Angsmart\Concerns;

use App\Enums\Angsmart\NursingCareStatus;
use App\Enums\Angsmart\SurgicalPhase;
use App\Support\Angsmart\AngsmartPatientRepository;

trait ResolvesAngsmartPatient
{
    /**
     * @return array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     age: int,
     *     room: string,
     *     bed: string,
     *     diagnosis: string,
     *     phase: SurgicalPhase,
     *     care_status: NursingCareStatus,
     *     procedure: string,
     *     needs_handover: bool
     * }
     */
    protected function resolveAngsmartPatient(string $patient): array
    {
        $model = app(AngsmartPatientRepository::class)->findBySlug($patient);

        if ($model === null) {
            abort(404);
        }

        return app(AngsmartPatientRepository::class)->presentPatient($model);
    }
}
