<?php

namespace App\Http\Requests\Ansafe\Concerns;

use App\Support\Ansafe\YoutubeEmbedUrl;
use Illuminate\Contracts\Validation\Validator;
use InvalidArgumentException;

trait NormalizesYoutubeUrl
{
    protected function prepareForValidation(): void
    {
        if (! $this->filled('youtube_url')) {
            return;
        }

        try {
            $this->merge([
                'embed_url' => YoutubeEmbedUrl::normalize((string) $this->input('youtube_url')),
            ]);
        } catch (InvalidArgumentException) {
            // embed_url stays missing; after() adds a youtube_url error.
        }
    }

    /**
     * @return list<callable(Validator): void>
     */
    protected function youtubeUrlNormalizationCallbacks(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if (! $this->filled('embed_url')) {
                    $validator->errors()->add('youtube_url', 'Link YouTube tidak valid.');
                }
            },
        ];
    }

    public function normalizedEmbedUrl(): string
    {
        return (string) $this->input('embed_url');
    }
}
