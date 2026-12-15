@props([
    'questionCatalog',
    'authPortalFields' => false,
])

@php
    $helpTextClass = $authPortalFields
        ? 'text-center text-xs text-rs-text-secondary'
        : 'text-xs text-rs-text-secondary';
    $blockClass = $authPortalFields
        ? 'space-y-1.5'
        : 'rounded-xl border border-rs-border p-3 space-y-2';
    $labelClass = $authPortalFields
        ? 'auth-portal-label'
        : 'text-sm font-medium';
    $fieldClass = $authPortalFields
        ? 'auth-portal-input'
        : 'w-full rounded-lg border border-rs-border px-2 py-2 text-sm';
@endphp

<div
    x-data="{
        catalog: @js($questionCatalog),
        selections: ['', '', ''],
        isTaken(key, index) {
            return this.selections.some((selected, i) => i !== index && selected === key);
        },
        onSelect(index, value) {
            this.selections[index] = value;
            for (let i = 0; i < this.selections.length; i += 1) {
                if (i === index) {
                    continue;
                }
                if (this.selections[i] !== '' && this.selections[i] === value) {
                    this.selections[i] = '';
                }
            }
        },
    }"
    class="space-y-3"
>
    <p class="{{ $helpTextClass }}">Pertanyaan ini hanya diisi sekali. Gunakan jawaban yang mudah Anda ingat jika lupa kata sandi.</p>

    @for ($i = 0; $i < 3; $i++)
        <div class="{{ $blockClass }}">
            <label class="{{ $labelClass }}">Pertanyaan {{ $i + 1 }}</label>
            <select
                name="questions[{{ $i }}][question_key]"
                required
                class="{{ $fieldClass }}"
                x-model="selections[{{ $i }}]"
                @change="onSelect({{ $i }}, $event.target.value)"
            >
                <option value="">Pilih pertanyaan</option>
                @foreach ($questionCatalog as $key => $label)
                    <option
                        value="{{ $key }}"
                        x-bind:disabled="isTaken(@js($key), {{ $i }})"
                    >{{ $label }}</option>
                @endforeach
            </select>
            <input
                name="questions[{{ $i }}][answer]"
                type="text"
                required
                minlength="2"
                class="{{ $fieldClass }}"
                placeholder="Jawaban"
            />
        </div>
    @endfor
</div>
