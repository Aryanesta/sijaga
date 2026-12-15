<?php

namespace App\Http\Requests\Integration\Patient;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'medical_record.unique' => 'No. RM sudah terdaftar. Gunakan nomor unik atau rawat ulang pasien yang sudah ada.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'medical_record' => 'No. RM',
        ];
    }

    public function rules(): array
    {
        /** @var Patient $patient */
        $patient = $this->route('patient');

        return [
            'name' => ['required', 'string', 'max:150'],
            'medical_record' => [
                'required',
                'string',
                'max:30',
                Rule::unique('patients', 'medical_record_no')->ignore($patient->id),
            ],
            'room_bed' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', Rule::in(['M', 'F'])],
            'diagnosis' => ['required', 'string', 'max:65535'],
            'procedure' => ['required', 'string', 'max:150'],
        ];
    }

    /**
     * @return array{
     *     name: string,
     *     medical_record_no: string,
     *     room_bed: string,
     *     date_of_birth: string,
     *     gender: string,
     *     diagnosis: string,
     *     procedure_type: string
     * }
     */
    public function toDto(): array
    {
        return [
            'name' => $this->string('name')->trim()->toString(),
            'medical_record_no' => $this->string('medical_record')->trim()->toString(),
            'room_bed' => $this->string('room_bed')->trim()->toString(),
            'date_of_birth' => $this->string('date_of_birth')->toString(),
            'gender' => $this->string('gender')->toString(),
            'diagnosis' => $this->string('diagnosis')->trim()->toString(),
            'procedure_type' => $this->string('procedure')->trim()->toString(),
        ];
    }
}
