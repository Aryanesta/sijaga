<?php

use App\Exceptions\Integration\ClosedPatientAdmissionException;
use App\Exceptions\Integration\NoActivePatientAdmissionException;
use App\Exceptions\Integration\PatientPortalUsernameTakenException;
use App\Exceptions\Integration\StaffNurseCannotBeDeletedException;
use App\Exceptions\Integration\StaffNurseUsernameTakenException;
use App\Http\Middleware\EnsureDischargedPatientPortalReadOnly;
use App\Http\Middleware\EnsurePatientPortalGuideAccess;
use App\Http\Middleware\EnsurePortalPasswordCredentialIsCurrent;
use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\RememberProfileReturn;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            RememberProfileReturn::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserRole::class,
            'patient.portal.guide' => EnsurePatientPortalGuideAccess::class,
            'patient.portal.discharged' => EnsureDischargedPatientPortalReadOnly::class,
            'portal.password.current' => EnsurePortalPasswordCredentialIsCurrent::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (PatientPortalUsernameTakenException $e, Request $request) {
            if (! $request->expectsJson()) {
                return null;
            }

            return response()->json([
                'message' => 'No. RM sudah digunakan sebagai akun login pasien lain.',
                'errors' => [
                    'medical_record' => ['No. RM sudah digunakan sebagai akun login pasien lain.'],
                ],
            ], 422);
        });

        $exceptions->render(function (StaffNurseUsernameTakenException $e, Request $request) {
            if (! $request->expectsJson()) {
                return null;
            }

            return response()->json([
                'message' => 'Username sudah digunakan akun lain.',
                'errors' => [
                    'username' => ['Username sudah digunakan akun lain.'],
                ],
            ], 422);
        });

        $exceptions->render(function (StaffNurseCannotBeDeletedException $e, Request $request) {
            if (! $request->expectsJson()) {
                return null;
            }

            $message = $e->userMessage();

            return response()->json([
                'message' => $message,
                'errors' => [
                    'user' => [$message],
                ],
            ], 422);
        });

        $exceptions->render(function (ClosedPatientAdmissionException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Periode rawat pasien sudah ditutup. Asesmen tidak dapat disimpan.',
                ], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'admission' => 'Periode rawat pasien sudah ditutup. Asesmen tidak dapat disimpan.',
                ]);
        });

        $exceptions->render(function (NoActivePatientAdmissionException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Pasien tidak memiliki periode rawat aktif. Asesmen tidak dapat disimpan.',
                ], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'admission' => 'Pasien tidak memiliki periode rawat aktif. Asesmen tidak dapat disimpan.',
                ]);
        });
    })->create();
