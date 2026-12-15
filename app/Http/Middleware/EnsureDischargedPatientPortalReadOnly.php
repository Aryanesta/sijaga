<?php

namespace App\Http\Middleware;

use App\Enums\PatientStatus;
use App\Enums\UserRole;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureDischargedPatientPortalReadOnly
{
    /**
     * Block mutating portal routes for discharged patients (read-only home allowed).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->role !== UserRole::Patient) {
            return $next($request);
        }

        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $next($request);
        }

        $patient = PatientPortalIdentity::patientForUser($user);

        if ($patient->status !== PatientStatus::Discharged) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Akun pasien dalam status dipulangkan. Hanya beranda yang dapat diakses.',
            ], 403);
        }

        return redirect()
            ->route('apps.surgicare.patient.index')
            ->with('portal_access_denied', 'Pasien sudah dipulangkan. Fitur ini tidak tersedia.');
    }
}
