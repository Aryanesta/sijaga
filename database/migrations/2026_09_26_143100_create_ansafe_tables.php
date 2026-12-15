<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mfs_indicator_master', function (Blueprint $table): void {
            $table->id();
            $table->string('indicator_name', 150);
            $table->unsignedInteger('sort_order');
        });

        Schema::create('mfs_indicator_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('indicator_id')->constrained('mfs_indicator_master')->cascadeOnDelete();
            $table->string('option_label', 150);
            $table->unsignedInteger('score');
        });

        Schema::create('mfs_assessments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'nurse_id')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('total_score');
            $table->enum('risk_category', ['LOW', 'MODERATE', 'HIGH']);
            $table->enum('shift', ['MORNING', 'AFTERNOON', 'NIGHT'])->nullable();
            $table->timestamp('recorded_at');

            $table->index(['patient_id', 'recorded_at']);
        });

        Schema::create('mfs_assessment_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('mfs_assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('indicator_id')->constrained('mfs_indicator_master')->restrictOnDelete();
            $table->foreignId('option_id')->constrained('mfs_indicator_options')->restrictOnDelete();

            $table->unique(['mfs_assessment_id', 'indicator_id']);
        });

        Schema::create('education_videos', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 200);
            $table->enum('category', ['PATIENT', 'FAMILY', 'SAFETY_TIPS'])->index();
            $table->string('embed_url', 255);
            $table->unsignedInteger('duration_seconds');
            $table->text('description')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_videos');
        Schema::dropIfExists('mfs_assessment_details');
        Schema::dropIfExists('mfs_assessments');
        Schema::dropIfExists('mfs_indicator_options');
        Schema::dropIfExists('mfs_indicator_master');
    }
};
