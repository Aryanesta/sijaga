<?php

namespace App\Http\Requests\Ansafe;

use Illuminate\Foundation\Http\FormRequest;

final class StorePatientEngagementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'video_id' => ['required', 'string', 'max:64'],
        ];
    }
}
