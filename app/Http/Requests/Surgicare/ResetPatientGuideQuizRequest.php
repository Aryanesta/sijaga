<?php

namespace App\Http\Requests\Surgicare;

use App\Support\Surgicare\Patient\PatientGuideTrack;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ResetPatientGuideQuizRequest extends FormRequest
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
            'track' => ['required', Rule::in([
                PatientGuideTrack::PreOp->value,
                PatientGuideTrack::PostOp->value,
            ])],
        ];
    }

    public function track(): PatientGuideTrack
    {
        return PatientGuideTrack::from($this->validated('track'));
    }
}
