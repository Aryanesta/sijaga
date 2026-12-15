<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class StorePatientController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        return redirect()
            ->route('apps.angsmart.patients.index')
            ->with('status', 'demo-patient-saved');
    }
}
