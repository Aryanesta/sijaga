<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_contents', function (Blueprint $table): void {
            $table->id();
            $table->enum('guide_type', ['PRE_OP', 'POST_OP', 'FAMILY', 'PORTAL_META']);
            $table->string('section_key', 50)->nullable();
            $table->string('title', 200);
            $table->json('content');
            $table->unsignedInteger('sort_order');
            $table->boolean('is_published')->default(false);
            $table->timestamp('updated_at')->useCurrent();
        });

        Schema::create('guide_checklist_items', function (Blueprint $table): void {
            $table->id();
            $table->enum('guide_type', ['PRE_OP', 'POST_OP', 'FAMILY']);
            $table->string('item_key', 80);
            $table->string('section_key', 50)->nullable();
            $table->string('item_text', 255);
            $table->unsignedInteger('sort_order');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_master')->default(true);

            $table->unique(['guide_type', 'item_key'], 'guide_checklist_type_item_key_unique');
        });

        Schema::create('patient_guide_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guide_content_id')->nullable()->constrained('guide_contents')->nullOnDelete();
            $table->enum('guide_type', ['PRE_OP', 'POST_OP', 'FAMILY']);
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->enum('checklist_status', ['NOT_STARTED', 'IN_PROGRESS', 'COMPLETED'])->default('NOT_STARTED');
            $table->timestamp('checklist_completed_at')->nullable();
            $table->boolean('checked_by_nurse')->default(false);
            $table->foreignIdFor(User::class, 'confirmed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['patient_id', 'guide_type'], 'patient_guide_logs_patient_type_unique');
        });

        Schema::create('patient_guide_checklist_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_guide_log_id')->constrained()->cascadeOnDelete();
            $table->foreignId('checklist_item_id')->constrained('guide_checklist_items')->restrictOnDelete();
            $table->boolean('is_checked')->default(false);
            $table->timestamp('checked_at')->nullable();

            $table->unique(['patient_guide_log_id', 'checklist_item_id'], 'patient_guide_log_checklist_item_unique');
            $table->index('patient_guide_log_id');
        });

        Schema::create('patient_family_question_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_family_question_notes');
        Schema::dropIfExists('patient_guide_checklist_answers');
        Schema::dropIfExists('patient_guide_logs');
        Schema::dropIfExists('guide_checklist_items');
        Schema::dropIfExists('guide_contents');
    }
};
