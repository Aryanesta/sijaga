<?php

namespace App\Http\Requests\Surgicare;

use App\Support\Surgicare\Patient\PatientGuideTrack;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class SyncPatientGuideContentRequest extends FormRequest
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
            'track.required' => 'Pilih tab materi yang valid.',
            'page.required' => 'Data pengaturan halaman wajib diisi.',
            'page.title.required' => 'Isi judul halaman terlebih dahulu.',
            'page.title.max' => 'Judul halaman maksimal 200 karakter.',
            'sections.present' => 'Daftar materi wajib dikirim.',
            'sections.*.section_key.required' => 'Setiap materi harus memiliki kunci internal.',
            'sections.*.title.required' => 'Isi judul setiap materi sebelum menyimpan.',
            'sections.*.title.max' => 'Judul materi maksimal 200 karakter.',
            'sections.*.sort_order.required' => 'Urutan tampil setiap materi wajib diisi.',
            'sections.*.sort_order.integer' => 'Urutan tampil materi harus berupa angka.',
            'sections.*.sort_order.min' => 'Urutan tampil materi minimal 1.',
            'sections.*.checklist_items.*.item_key.required' => 'Setiap item checklist harus memiliki kunci internal.',
            'sections.*.checklist_items.*.item_text.max' => 'Teks pernyataan checklist maksimal 255 karakter.',
            'sections.*.checklist_items.*.sort_order.required' => 'Urutan item checklist wajib diisi.',
            'sections.*.checklist_items.*.sort_order.integer' => 'Urutan item checklist harus berupa angka.',
            'sections.*.checklist_items.*.sort_order.min' => 'Urutan item checklist minimal 1.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'page.title' => 'Judul halaman',
            'sections.*.title' => 'Judul materi',
            'sections.*.checklist_items.*.item_text' => 'Teks pernyataan checklist',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->input('sections', []) as $sectionIndex => $section) {
                if (! is_array($section)) {
                    continue;
                }

                $title = trim((string) ($section['title'] ?? ''));
                $displayTitle = $title !== '' ? $title : 'Judul belum diisi';
                $sortOrder = max(1, (int) ($section['sort_order'] ?? ($sectionIndex + 1)));

                foreach ($section['checklist_items'] ?? [] as $itemIndex => $item) {
                    if (! is_array($item)) {
                        continue;
                    }

                    if (trim((string) ($item['item_text'] ?? '')) === '') {
                        $validator->errors()->add(
                            "sections.{$sectionIndex}.checklist_items.{$itemIndex}.item_text",
                            'Materi «'.$displayTitle.'» (urutan '.$sortOrder.'): isi teks pernyataan checklist item ke-'.($itemIndex + 1).'.',
                        );
                    }
                }
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'track' => ['required', Rule::enum(PatientGuideTrack::class)],
            'page' => ['required', 'array'],
            'page.title' => ['required', 'string', 'max:200'],
            'page.is_published' => ['sometimes', 'boolean'],
            'page.intro' => ['nullable', 'string'],
            'page.disclaimer' => ['nullable', 'string'],
            'page.feedback_partial' => ['nullable', 'string'],
            'page.feedback_complete' => ['nullable', 'string'],
            'page.question_notes_title' => ['nullable', 'string', 'max:200'],
            'page.question_notes_placeholder' => ['nullable', 'string', 'max:255'],
            'page.why_family_body' => ['nullable', 'string'],
            'page.why_family_points' => ['nullable', 'array'],
            'page.why_family_points.*' => ['nullable', 'string', 'max:500'],
            'sections' => ['present', 'array'],
            'sections.*.id' => ['nullable', 'integer'],
            'sections.*.section_key' => ['required', 'string', 'max:50'],
            'sections.*.title' => ['required', 'string', 'max:200'],
            'sections.*.sort_order' => ['required', 'integer', 'min:1'],
            'sections.*.is_published' => ['sometimes', 'boolean'],
            'sections.*.why_important' => ['nullable', 'string'],
            'sections.*.summary' => ['nullable', 'string', 'max:255'],
            'sections.*.badge' => ['nullable', 'string', 'max:100'],
            'sections.*.topics' => ['nullable', 'array'],
            'sections.*.topics.*.title' => ['nullable', 'string', 'max:200'],
            'sections.*.topics.*.body' => ['nullable', 'string'],
            'sections.*.topics.*.points' => ['nullable', 'array'],
            'sections.*.topics.*.points.*' => ['nullable', 'string', 'max:500'],
            'sections.*.restrictions' => ['nullable', 'array'],
            'sections.*.restrictions.*.action' => ['nullable', 'string', 'max:255'],
            'sections.*.restrictions.*.risk' => ['nullable', 'string', 'max:255'],
            'sections.*.checklist_items' => ['nullable', 'array'],
            'sections.*.checklist_items.*.id' => ['nullable', 'integer'],
            'sections.*.checklist_items.*.item_key' => ['required', 'string', 'max:80'],
            'sections.*.checklist_items.*.item_text' => ['string', 'max:255'],
            'sections.*.checklist_items.*.sort_order' => ['required', 'integer', 'min:1'],
            'sections.*.checklist_items.*.is_active' => ['sometimes', 'boolean'],
            'sections.*.checklist_items.*.is_master' => ['sometimes', 'boolean'],
        ];
    }

    public function track(): PatientGuideTrack
    {
        return PatientGuideTrack::from($this->validated('track'));
    }

    /**
     * @return array<string, mixed>
     */
    public function pagePayload(): array
    {
        return $this->validated('page');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function sectionsPayload(): array
    {
        return $this->validated('sections');
    }
}
