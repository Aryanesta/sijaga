<?php

namespace App\Http\Requests\Surgicare;

use App\Support\Surgicare\Patient\PatientGuideTrack;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class SyncPatientGuideQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'track.required' => 'Pilih tab quiz yang valid.',
            'questions.present' => 'Daftar pertanyaan wajib dikirim.',
            'questions.*.question_key.required' => 'Setiap pertanyaan harus memiliki kunci internal.',
            'questions.*.question_text.required' => 'Isi teks setiap pertanyaan sebelum menyimpan.',
            'questions.*.sort_order.required' => 'Urutan tampil setiap pertanyaan wajib diisi.',
            'questions.*.sort_order.integer' => 'Urutan tampil pertanyaan harus berupa angka.',
            'questions.*.sort_order.min' => 'Urutan tampil pertanyaan minimal 1.',
            'questions.*.options.required' => 'Setiap pertanyaan harus memiliki pilihan jawaban.',
            'questions.*.options.min' => 'Setiap pertanyaan minimal memiliki 2 pilihan jawaban.',
            'questions.*.options.*.option_text.required' => 'Isi teks setiap pilihan jawaban sebelum menyimpan.',
            'questions.*.options.*.option_text.max' => 'Teks pilihan jawaban maksimal 255 karakter.',
            'questions.*.options.*.sort_order.required' => 'Urutan pilihan jawaban wajib diisi.',
            'questions.*.options.*.sort_order.integer' => 'Urutan pilihan jawaban harus berupa angka.',
            'questions.*.options.*.sort_order.min' => 'Urutan pilihan jawaban minimal 1.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'questions.*.question_text' => 'Teks pertanyaan',
            'questions.*.options.*.option_text' => 'Teks pilihan jawaban',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'track' => ['required', Rule::in([PatientGuideTrack::PreOp->value, PatientGuideTrack::PostOp->value])],
            'questions' => ['present', 'array'],
            'questions.*.id' => ['nullable', 'integer'],
            'questions.*.question_key' => ['required', 'string', 'max:80'],
            'questions.*.question_text' => ['string'],
            'questions.*.sort_order' => ['required', 'integer', 'min:1'],
            'questions.*.is_active' => ['sometimes', 'boolean'],
            'questions.*.feedback_correct' => ['nullable', 'string'],
            'questions.*.feedback_incorrect' => ['nullable', 'string'],
            'questions.*.review_route' => ['nullable', 'string', 'max:255'],
            'questions.*.options' => ['required', 'array', 'min:2'],
            'questions.*.options.*.id' => ['nullable', 'integer'],
            'questions.*.options.*.option_text' => ['string', 'max:255'],
            'questions.*.options.*.is_correct' => ['required', 'boolean'],
            'questions.*.options.*.sort_order' => ['required', 'integer', 'min:1'],
        ];
    }

    public function track(): PatientGuideTrack
    {
        return PatientGuideTrack::from($this->validated('track'));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function questionsPayload(): array
    {
        return $this->validated('questions');
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->input('questions', []) as $index => $question) {
                if (! is_array($question)) {
                    continue;
                }

                $questionPreview = trim((string) ($question['question_text'] ?? ''));
                $label = $questionPreview !== ''
                    ? (mb_strlen($questionPreview) > 60 ? mb_substr($questionPreview, 0, 60).'…' : $questionPreview)
                    : 'Pertanyaan ke-'.($index + 1);

                if ($questionPreview === '') {
                    $validator->errors()->add(
                        "questions.{$index}.question_text",
                        'Pertanyaan ke-'.($index + 1).': isi teks pertanyaan sebelum menyimpan.',
                    );
                }

                foreach ($question['options'] ?? [] as $optionIndex => $option) {
                    if (! is_array($option)) {
                        continue;
                    }

                    if (trim((string) ($option['option_text'] ?? '')) === '') {
                        $validator->errors()->add(
                            "questions.{$index}.options.{$optionIndex}.option_text",
                            'Pertanyaan «'.$label.'»: isi teks pilihan jawaban ke-'.($optionIndex + 1).'.',
                        );
                    }
                }

                $correctCount = collect($question['options'] ?? [])
                    ->filter(static fn ($option): bool => (bool) ($option['is_correct'] ?? false))
                    ->count();

                if ($correctCount !== 1) {
                    $validator->errors()->add(
                        "questions.{$index}.options",
                        'Pertanyaan «'.$label.'»: tentukan tepat satu jawaban benar.',
                    );
                }
            }
        });
    }
}
