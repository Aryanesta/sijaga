<?php

namespace App\Http\Requests\Angsmart;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreShiftReportRequest extends FormRequest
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
            'patient_slug' => ['required', 'string', 'max:120'],
            'report_content' => ['required', 'string', 'max:10000'],
            'shift' => ['required', 'string', Rule::in(['pagi', 'siang', 'malam'])],
            'outgoing_nurse' => ['nullable', 'string', 'max:120'],
            'incoming_nurse' => ['nullable', 'string', 'max:120'],
        ];
    }
}
