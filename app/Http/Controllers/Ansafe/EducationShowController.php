<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Models\EducationVideo;
use App\Models\EducationVideoEngagement;
use App\Models\Patient;
use App\Support\Ansafe\AnsafeDemoData;
use App\Support\Ansafe\EducationVideoRepository;
use App\Support\Hospital\ActivePatientListRepository;
use Illuminate\View\View;

final class EducationShowController extends Controller
{
    public function __invoke(
        EducationVideo $video,
        EducationVideoRepository $repository,
        ActivePatientListRepository $activePatients,
    ): View {
        $record = $repository->toFrontend($video);

        $engagements = $video->engagements()
            ->with('patient')
            ->orderByDesc('recorded_at')
            ->get();

        $watchEvents = $engagements
            ->map(function (EducationVideoEngagement $engagement): array {
                return [
                    'patient_name' => $engagement->patient?->name ?? '—',
                    'viewed_by' => $engagement->viewed_by->toFrontendId(),
                    'viewed_at' => $engagement->recorded_at->format('d/m/Y H:i'),
                ];
            })
            ->all();

        $watchedSlugs = $engagements
            ->pluck('patient.slug')
            ->filter()
            ->unique()
            ->all();

        $notWatched = $activePatients->activePatientsQuery()
            ->get()
            ->map(fn (Patient $p): array => [
                'slug' => $p->slug,
                'name' => $p->name,
            ])
            ->filter(fn (array $patient): bool => ! in_array($patient['slug'], $watchedSlugs, true))
            ->values()
            ->all();

        return view('apps.ansafe.education.show', [
            'video' => $record,
            'categories' => AnsafeDemoData::educationCategories(),
            'watchEvents' => $watchEvents,
            'notWatchedPatients' => $notWatched,
        ]);
    }
}
