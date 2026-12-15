<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Models\EducationVideo;
use App\Support\Ansafe\EducationVideoRepository;
use Illuminate\Http\RedirectResponse;

final class EducationPublishController extends Controller
{
    public function __invoke(EducationVideo $video, EducationVideoRepository $repository): RedirectResponse
    {
        $repository->publish($video);

        return redirect()
            ->route('apps.ansafe.education.show', $video)
            ->with('status', 'Video diaktifkan kembali.');
    }
}
