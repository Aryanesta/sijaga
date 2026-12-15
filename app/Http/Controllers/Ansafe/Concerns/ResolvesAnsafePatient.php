<?php

namespace App\Http\Controllers\Ansafe\Concerns;

use App\Models\Patient;
use App\Support\Ansafe\AnsafePatientPresenter;

trait ResolvesAnsafePatient
{
    /**
     * @return array<string, mixed>
     */
    protected function resolvePatient(string $patient): array
    {
        $model = Patient::query()
            ->where('slug', $patient)
            ->first();

        if ($model === null) {
            abort(404);
        }

        return AnsafePatientPresenter::forTable($model);
    }
}
