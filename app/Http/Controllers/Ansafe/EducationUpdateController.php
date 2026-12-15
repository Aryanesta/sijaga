<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ansafe\UpdateEducationVideoRequest;
use App\Models\EducationVideo;
use App\Support\Ansafe\EducationVideoRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

final class EducationUpdateController extends Controller
{
    public function __invoke(UpdateEducationVideoRequest $request, EducationVideo $video, EducationVideoRepository $repository): RedirectResponse
    {
        $payload = [
            ...$request->safe()->only(['title', 'description', 'category_id']),
            'embed_url' => $request->normalizedEmbedUrl(),
        ];

        if ($request->boolean('remove_thumbnail') && $video->thumbnail_path !== null) {
            Storage::disk('public')->delete($video->thumbnail_path);
            $payload['thumbnail_path'] = null;
        } elseif ($request->hasFile('thumbnail')) {
            if ($video->thumbnail_path !== null) {
                Storage::disk('public')->delete($video->thumbnail_path);
            }

            $payload['thumbnail_path'] = $request->file('thumbnail')->store('ansafe/education-thumbnails', 'public');
        }

        $repository->update($video, $payload);

        return redirect()
            ->route('apps.ansafe.education.show', $video)
            ->with('status', 'Video diperbarui.');
    }
}
