<?php

namespace App\Http\Requests\Ansafe;

use App\Http\Requests\Ansafe\Concerns\NormalizesYoutubeUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateEducationVideoRequest extends FormRequest
{
    use NormalizesYoutubeUrl;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'youtube_url' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category_id' => ['required', 'string', Rule::in(['pasien', 'keluarga', 'tips'])],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_thumbnail' => ['sometimes', 'boolean'],
        ];
    }

    public function after(): array
    {
        return $this->youtubeUrlNormalizationCallbacks();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'youtube_url.required' => 'Link video YouTube wajib diisi.',
        ];
    }
}
