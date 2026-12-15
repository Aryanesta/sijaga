<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ansafe\StoreEducationVideoRequest;
use App\Support\Ansafe\EducationVideoRepository;
use Illuminate\Http\RedirectResponse;

final class EducationStoreController extends Controller
{
    public function __invoke(StoreEducationVideoRequest $request, EducationVideoRepository $repository): RedirectResponse
    {
        $payload = [
            ...$request->safe()->only(['title', 'description', 'category_id']),
            'embed_url' => $request->normalizedEmbedUrl(),
            'thumbnail_path' => null,
        ];

        if ($request->hasFile('thumbnail')) {
            $payload['thumbnail_path'] = $request->file('thumbnail')->store('ansafe/education-thumbnails', 'public');
        }

        $video = $repository->store($payload);

        return redirect()
            ->route('apps.ansafe.education.show', $video)
            ->with('status', 'Video disimpan.');
    }
}
