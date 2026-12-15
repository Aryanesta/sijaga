<div class="space-y-3">
    <template x-for="(section, index) in sortedSections" :key="section.section_key">
        <x-ansafe.family-monitoring-content.section-card />
    </template>
</div>
