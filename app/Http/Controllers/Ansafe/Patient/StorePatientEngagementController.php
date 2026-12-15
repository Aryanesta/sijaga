<?php

namespace App\Http\Controllers\Ansafe\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ansafe\StorePatientEngagementRequest;
use App\Models\EducationVideo;
use App\Models\Patient;
use App\Support\Ansafe\PatientEngagementRepository;
use Illuminate\Http\RedirectResponse;

final class StorePatientEngagementController extends Controller
{
    public function __invoke(StorePatientEngagementRequest $request, PatientEngagementRepository $repository): RedirectResponse
    {
        $user = $request->user();
        $patient = $user?->patient_id !== null
            ? Patient::query()->find($user->patient_id)
            : null;

        if ($patient === null) {
            abort(403);
        }

        $video = EducationVideo::query()->where('slug', $request->validated('video_id'))->first();

        if ($video === null) {
            abort(404);
        }

        $repository->recordUnderstood(
            $patient,
            $video,
            $repository->requiredViewerForVideo($video),
        );

        return redirect()
            ->route('apps.ansafe.patient.index')
            ->with('status', 'Terima kasih. Status pemahaman telah dicatat.');
    }
}
