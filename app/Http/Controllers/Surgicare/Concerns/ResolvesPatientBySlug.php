<?php

namespace App\Http\Controllers\Surgicare\Concerns;

use App\Models\Patient;

trait ResolvesPatientBySlug
{
    protected function resolvePatientBySlug(string $slug): Patient
    {
        return Patient::query()->where('slug', $slug)->firstOrFail();
    }
}
