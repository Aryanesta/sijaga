<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_quiz_questions', function (Blueprint $table): void {
            $table->id();
            $table->enum('guide_type', ['PRE_OP', 'POST_OP']);
            $table->string('question_key', 80);
            $table->text('question_text');
            $table->json('metadata')->nullable();
            $table->unsignedInteger('sort_order');
            $table->boolean('is_active')->default(true);

            $table->unique(['guide_type', 'question_key'], 'guide_quiz_type_question_key_unique');
        });

        Schema::create('guide_quiz_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('question_id')->constrained('guide_quiz_questions')->cascadeOnDelete();
            $table->string('option_text', 255);
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('sort_order');
        });

        Schema::create('patient_guide_quiz_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->enum('guide_type', ['PRE_OP', 'POST_OP']);
            $table->foreignId('patient_guide_log_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('total_score');
            $table->unsignedInteger('max_score');
            $table->enum('verification_status', [
                'PENDING_REVIEW',
                'NEEDS_FURTHER_EDUCATION',
                'UNDERSTOOD',
            ])->default('PENDING_REVIEW')->index();
            $table->foreignIdFor(User::class, 'reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('submitted_at');

            $table->index(['patient_id', 'guide_type', 'submitted_at'], 'pgqa_patient_guide_submitted_idx');
        });

        Schema::create('patient_guide_quiz_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_attempt_id')->constrained('patient_guide_quiz_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('guide_quiz_questions')->restrictOnDelete();
            $table->foreignId('selected_option_id')->constrained('guide_quiz_options')->restrictOnDelete();
            $table->boolean('is_correct');

            $table->unique(['quiz_attempt_id', 'question_id']);
        });

        Schema::create('support_item_master', function (Blueprint $table): void {
            $table->id();
            $table->enum('phase_type', ['PRE_OP', 'POST_OP']);
            $table->string('item_text', 255);
            $table->unsignedInteger('sort_order');
            $table->boolean('is_active')->default(true);
        });

        Schema::create('family_support_checklist_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('support_item_id')->constrained('support_item_master')->restrictOnDelete();
            $table->boolean('is_done')->default(false);
            $table->timestamp('done_at')->nullable();
            $table->foreignId('done_by_family_id')->nullable()->constrained('family_members')->nullOnDelete();
            $table->text('notes')->nullable();

            $table->unique(['patient_id', 'support_item_id'], 'fsca_patient_support_item_unique');
            $table->index(['patient_id', 'support_item_id'], 'fsca_patient_support_item_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_support_checklist_answers');
        Schema::dropIfExists('support_item_master');
        Schema::dropIfExists('patient_guide_quiz_answers');
        Schema::dropIfExists('patient_guide_quiz_attempts');
        Schema::dropIfExists('guide_quiz_options');
        Schema::dropIfExists('guide_quiz_questions');
    }
};
