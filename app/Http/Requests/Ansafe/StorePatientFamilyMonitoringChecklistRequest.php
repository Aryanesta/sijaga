<?php

namespace App\Http\Requests\Ansafe;

use Illuminate\Foundation\Http\FormRequest;

final class StorePatientFamilyMonitoringChecklistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->patient_id !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'item_id' => ['required', 'string', 'max:80'],
            'checked' => ['required', 'boolean'],
        ];
    }
}
