<div class="border-l-4 border-amber-400 pl-4 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-sm font-semibold text-rs-text-primary">3. Checklist konfirmasi</h3>
        <button type="button" class="text-sm font-semibold text-surgicare-brand-mid hover:text-surgicare-brand-dark hover:underline" @click="addChecklistItem(section)">
            + Tambah item checklist
        </button>
    </div>

    <div class="overflow-x-auto rounded-xl border border-rs-border" x-show="section.checklist_items.length > 0">
        <table class="min-w-full text-sm">
            <thead class="bg-rs-background text-rs-text-secondary">
                <tr>
                    <th class="px-3 py-2.5 text-left font-semibold">Teks pernyataan</th>
                    <th class="px-3 py-2.5 text-left font-semibold w-24">Urutan</th>
                    <th class="px-3 py-2.5 text-center font-semibold min-w-[8.5rem]">Wajib untuk selesai</th>
                    <th class="px-3 py-2.5 text-center font-semibold w-20">Aktif</th>
                    <th class="px-3 py-2.5 w-16"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-rs-border bg-rs-surface">
                <template x-for="(item, itemIndex) in section.checklist_items" :key="item.item_key">
                    <tr>
                        <td class="px-3 py-2">
                            <input type="text" x-model="item.item_text" class="w-full rounded-lg border border-rs-border px-2 py-1.5 text-sm" />
                        </td>
                        <td class="px-3 py-2">
                            <input type="number" min="1" x-model.number="item.sort_order" class="w-full rounded-lg border border-rs-border px-2 py-1.5 text-sm" />
                        </td>
                        <td class="px-3 py-2 text-center">
                            <input
                                type="checkbox"
                                x-model="item.is_master"
                                class="rounded border-rs-border text-surgicare-brand-mid focus:ring-surgicare-brand-mid/40"
                                title="Wajib untuk selesai"
                            />
                        </td>
                        <td class="px-3 py-2 text-center">
                            <input type="checkbox" x-model="item.is_active" class="rounded border-rs-border text-surgicare-brand-mid focus:ring-surgicare-brand-mid/40" />
                        </td>
                        <td class="px-3 py-2">
                            <button type="button" class="text-xs font-semibold text-rs-emergency whitespace-nowrap" @click="removeChecklistItem(section, itemIndex)">Hapus</button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <p
        x-show="section.checklist_items.length === 0"
        class="text-sm text-rs-text-secondary italic rounded-xl border border-dashed border-rs-border px-4 py-4 text-center"
    >
        Tidak ada item checklist — pasien hanya membaca materi edukasi.
    </p>
</div>
