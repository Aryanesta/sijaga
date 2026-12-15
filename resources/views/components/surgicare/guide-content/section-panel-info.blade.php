<div class="border-l-4 border-surgicare-brand pl-4 space-y-4">
    <h3 class="text-sm font-semibold text-rs-text-primary">1. Identitas materi</h3>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Judul materi</label>
            <input type="text" x-model="section.title" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm focus:border-surgicare-brand-mid focus:ring-surgicare-brand-mid/40" />
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Urutan tampil</label>
            <input
                type="number"
                min="1"
                x-model.number="section.sort_order"
                @change="updateSectionSortOrder(section)"
                class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"
            />
            <p class="mt-1 text-xs text-rs-text-secondary">
                Urutan 1 = paling atas. Jika nomor sudah dipakai, materi di posisi tersebut dan di bawahnya bergeser ke belakang.
            </p>
        </div>
    </div>

    <template x-if="!isFamilyGuide">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Mengapa penting</label>
            <textarea rows="3" x-model="section.why_important" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm"></textarea>
        </div>
    </template>

    <template x-if="isFamilyGuide">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Badge</label>
                <input type="text" x-model="section.badge" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-rs-text-secondary mb-1">Ringkasan</label>
                <input type="text" x-model="section.summary" class="w-full rounded-xl border border-rs-border px-3 py-2 text-sm" />
            </div>
        </div>
    </template>
</div>
