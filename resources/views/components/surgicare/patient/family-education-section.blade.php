@props([
    'familyEducation',
])

<section class="mt-6 border-t border-rs-border/60 pt-6">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <h3 class="text-base font-bold text-rs-text-primary">{{ $familyEducation['title'] }}</h3>
        <x-surgicare.status-badge
            :label="$familyEducation['complete'] ? 'Selesai' : 'Belum selesai'"
            :tone="$familyEducation['complete'] ? 'success' : 'info'"
        />
    </div>
    <p class="mt-2 text-sm text-rs-text-primary/80">{{ $familyEducation['description'] }}</p>
    <div class="mt-4">
        <x-surgicare.patient.primary-cta-link
            :href="route($familyEducation['route'])"
            :label="$familyEducation['action_label']"
        />
    </div>
</section>
