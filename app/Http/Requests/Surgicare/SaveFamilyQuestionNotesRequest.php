<?php

namespace App\Http\Requests\Surgicare;

use Illuminate\Foundation\Http\FormRequest;

final class SaveFamilyQuestionNotesRequest extends FormRequest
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
            'notes' => ['required', 'string', 'max:5000'],
        ];
    }
}
