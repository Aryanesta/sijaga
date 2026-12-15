<?php

namespace App\Http\Requests\Angsmart;

use Illuminate\Foundation\Http\FormRequest;

final class DestroyNursingCareRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
