@props([
    'topics' => [],
])

<div class="space-y-4">
    @foreach ($topics as $topic)
        <div class="rounded-xl border border-surgicare-brand-light/25 bg-white/80 px-4 py-3">
            <h4 class="text-sm font-semibold text-surgicare-brand-dark">{{ $topic['title'] }}</h4>
            @if (! empty($topic['body'] ?? null))
                <p class="mt-2 surgicare-patient-edu-copy">{{ $topic['body'] }}</p>
            @elseif (! empty($topic['points'] ?? []))
                <ul class="mt-2 list-disc space-y-1.5 pl-5 surgicare-patient-edu-copy">
                    @foreach ($topic['points'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach
</div>
