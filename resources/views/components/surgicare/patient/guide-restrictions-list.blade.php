@props([
    'items' => [],
])

<div class="space-y-3 md:hidden">
    @foreach ($items as $row)
        <div class="rounded-xl border border-surgicare-brand-light/25 bg-white/80 px-4 py-3">
            <p class="text-sm font-semibold text-rs-text-primary">{{ $row['action'] }}</p>
            <p class="mt-2 surgicare-patient-edu-copy">{{ $row['risk'] }}</p>
        </div>
    @endforeach
</div>

<div class="hidden overflow-x-auto rounded-xl border border-surgicare-glass-border md:block surgicare-patient-glass-card">
    <table class="min-w-full text-sm">
        <thead class="bg-white/50 text-left">
            <tr>
                <th scope="col" class="px-4 py-3 font-semibold text-surgicare-brand-dark">Tindakan</th>
                <th scope="col" class="px-4 py-3 font-semibold text-surgicare-brand-dark">Mengapa berisiko</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-surgicare-brand-light/20">
            @foreach ($items as $row)
                <tr class="bg-white/30">
                    <td class="px-4 py-3 align-top text-rs-text-primary">{{ $row['action'] }}</td>
                    <td class="px-4 py-3 align-top surgicare-patient-edu-copy">{{ $row['risk'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
