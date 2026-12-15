<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Models\EducationVideo;
use App\Support\Ansafe\EducationVideoRepository;
use Illuminate\Http\RedirectResponse;

final class EducationDestroyController extends Controller
{
    public function __invoke(EducationVideo $video, EducationVideoRepository $repository): RedirectResponse
    {
        $repository->destroy($video);

        return redirect()
            ->route('apps.ansafe.education.index')
            ->with('status', 'Video dihapus.');
    }
}
