<div class="space-y-3">
    <template x-for="(question, index) in sortedQuestions" :key="questionRowKey(question)">
        <x-surgicare.quiz-content.question-card />
    </template>
</div>
