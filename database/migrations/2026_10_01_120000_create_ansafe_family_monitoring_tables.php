<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ansafe_family_monitoring_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('section_key', 50)->unique();
            $table->string('title', 200);
            $table->json('content');
            $table->unsignedInteger('sort_order');
            $table->boolean('is_published')->default(false);
            $table->timestamp('updated_at')->useCurrent();
        });

        Schema::create('ansafe_family_monitoring_checklist_items', function (Blueprint $table): void {
            $table->id();
            $table->string('section_key', 50)->index();
            $table->string('item_key', 80)->unique();
            $table->string('item_text', 255);
            $table->unsignedInteger('sort_order');
            $table->boolean('is_active')->default(true);
        });

        Schema::create('ansafe_family_monitoring_checklist_answers', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('patient_admission_id');
            $table->unsignedBigInteger('checklist_item_id');
            $table->foreign('patient_admission_id', 'ansafe_fm_answers_admission_fk')
                ->references('id')
                ->on('patient_admissions')
                ->cascadeOnDelete();
            $table->foreign('checklist_item_id', 'ansafe_fm_answers_item_fk')
                ->references('id')
                ->on('ansafe_family_monitoring_checklist_items')
                ->restrictOnDelete();
            $table->boolean('is_checked')->default(false);
            $table->timestamp('checked_at')->nullable();

            $table->unique(
                ['patient_admission_id', 'checklist_item_id'],
                'ansafe_fm_answers_admission_item_unique',
            );
            $table->index('patient_admission_id', 'ansafe_fm_answers_admission_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ansafe_family_monitoring_checklist_answers');
        Schema::dropIfExists('ansafe_family_monitoring_checklist_items');
        Schema::dropIfExists('ansafe_family_monitoring_sections');
    }
};
