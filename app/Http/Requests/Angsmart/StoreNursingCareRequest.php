<?php

namespace App\Http\Requests\Angsmart;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreNursingCareRequest extends FormRequest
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
        return [
            'care_actions' => ['required', 'string', 'max:5000'],
            'shift' => ['required', 'string', Rule::in(['pagi', 'siang', 'malam'])],
            'status' => [
                'required',
                'string',
                Rule::in([
                    'dalam_asuhan',
                    'menunggu_tindakan',
                    'perlu_handover',
                    'selesai',
                    'dalam_proses',
                    'belum',
                ]),
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
