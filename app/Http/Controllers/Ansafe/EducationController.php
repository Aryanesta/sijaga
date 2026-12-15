<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Support\Ansafe\AnsafeDemoData;
use App\Support\Ansafe\EducationVideoRepository;
use Illuminate\View\View;

final class EducationController extends Controller
{
    public function __invoke(EducationVideoRepository $repository): View
    {
        $categories = AnsafeDemoData::educationCategories();

        return view('apps.ansafe.education.index', [
            'videos' => $repository->allVideosForStaffGallery(),
            'categories' => $categories,
            'formInitial' => [
                'title' => old('title', ''),
                'description' => old('description', ''),
                'category_id' => old('category_id', $categories[0]['id'] ?? 'pasien'),
                'youtube_url' => old('youtube_url', ''),
            ],
            'openCreateModal' => request()->boolean('create') || session()->get('errors')?->isNotEmpty(),
        ]);
    }
}
