<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Support\Hospital\PatientPortalWriteAccess;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use App\Support\Surgicare\Patient\PatientPortalMetaRepository;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsurePatientPortalGuideAccess
{
    public function __construct(
        private readonly GuideProgressRepository $progressRepository,
        private readonly PatientPortalMetaRepository $portalMeta,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! ($user->role instanceof UserRole) || $user->role !== UserRole::Patient) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if ($routeName === null) {
            return $next($request);
        }

        $patient = PatientPortalIdentity::patientForUser($user);

        if (! PatientPortalWriteAccess::canWrite($patient)) {
            return $next($request);
        }

        $summary = $this->progressRepository->completionSummary($patient);

        if ($this->portalMeta->isRouteAccessible($routeName, $summary)) {
            return $next($request);
        }

        $redirectRoute = $this->portalMeta->redirectRouteForDeniedAccess($routeName, $summary);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->portalMeta->lockMessageForRoute($routeName),
            ], 403);
        }

        return redirect()
            ->route($redirectRoute)
            ->with('portal_access_denied', $this->portalMeta->lockMessageForRoute($routeName));
    }
}
