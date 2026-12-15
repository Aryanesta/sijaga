<?php

namespace App\Http\Requests\Ansafe;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

final class SyncFamilyMonitoringContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && (
            $user->isNurse()
            || $user->isSuperAdmin()
            || $user->hasRole(UserRole::Admin)
        );
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'page.required' => 'Data pengaturan halaman wajib diisi.',
            'page.title.required' => 'Isi judul halaman terlebih dahulu.',
            'page.title.max' => 'Judul halaman maksimal 200 karakter.',
            'sections.present' => 'Daftar materi wajib dikirim.',
            'sections.*.section_key.required' => 'Setiap materi harus memiliki kunci internal.',
            'sections.*.title.required' => 'Isi judul setiap materi sebelum menyimpan.',
            'sections.*.title.max' => 'Judul materi maksimal 200 karakter.',
            'sections.*.sort_order.required' => 'Urutan tampil setiap materi wajib diisi.',
            'sections.*.checklist_items.*.item_key.required' => 'Setiap item checklist harus memiliki kunci internal.',
            'sections.*.checklist_items.*.item_text.max' => 'Teks pernyataan checklist maksimal 255 karakter.',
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
            'page' => ['required', 'array'],
            'page.title' => ['required', 'string', 'max:200'],
            'page.is_published' => ['sometimes', 'boolean'],
            'page.intro' => ['nullable', 'string'],
            'page.disclaimer' => ['nullable', 'string'],
            'page.intro_why_body' => ['nullable', 'string'],
            'page.intro_why_main_steps' => ['nullable', 'array'],
            'page.intro_why_main_steps.*' => ['nullable', 'string', 'max:500'],
            'page.when_to_call_points' => ['nullable', 'array'],
            'page.when_to_call_points.*' => ['nullable', 'string', 'max:500'],
            'page.when_to_call_fall_paragraph' => ['nullable', 'string'],
            'page.when_to_call_principle' => ['nullable', 'string'],
            'page.summary_checklist' => ['nullable', 'array'],
            'page.summary_checklist.*.step' => ['nullable', 'string', 'max:10'],
            'page.summary_checklist.*.label' => ['nullable', 'string', 'max:255'],
            'sections' => ['present', 'array'],
            'sections.*.id' => ['nullable', 'integer'],
            'sections.*.section_key' => ['required', 'string', 'max:50'],
            'sections.*.title' => ['required', 'string', 'max:200'],
            'sections.*.sort_order' => ['required', 'integer', 'min:1'],
            'sections.*.is_published' => ['sometimes', 'boolean'],
            'sections.*.why_important' => ['nullable', 'string'],
            'sections.*.topics' => ['nullable', 'array'],
            'sections.*.topics.*.title' => ['nullable', 'string', 'max:200'],
            'sections.*.topics.*.points' => ['nullable', 'array'],
            'sections.*.topics.*.points.*' => ['nullable', 'string', 'max:500'],
            'sections.*.family_notes' => ['nullable', 'array'],
            'sections.*.family_notes.*' => ['nullable', 'string', 'max:500'],
            'sections.*.checklist_items' => ['nullable', 'array'],
            'sections.*.checklist_items.*.id' => ['nullable', 'integer'],
            'sections.*.checklist_items.*.item_key' => ['required', 'string', 'max:80'],
            'sections.*.checklist_items.*.item_text' => ['string', 'max:255'],
            'sections.*.checklist_items.*.sort_order' => ['required', 'integer', 'min:1'],
            'sections.*.checklist_items.*.is_active' => ['sometimes', 'boolean'],
        ];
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
