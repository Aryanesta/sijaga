<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nursing_diagnosis_master', function (Blueprint $table): void {
            $table->id();
            $table->string('diagnosis_code', 20)->nullable();
            $table->string('diagnosis_name', 255);
            $table->text('goal');
            $table->text('intervention');
            $table->timestamps();
        });

        Schema::create('nursing_cares', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'nurse_id')->constrained('users')->restrictOnDelete();
            $table->text('care_actions');
            $table->enum('shift', ['MORNING', 'AFTERNOON', 'NIGHT']);
            $table->enum('care_status', [
                'IN_CARE',
                'AWAITING_ACTION',
                'NEEDS_HANDOVER',
                'COMPLETED',
            ]);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'care_status']);
        });

        Schema::create('shift_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'nurse_id')->constrained('users')->restrictOnDelete();
            $table->enum('shift', ['MORNING', 'AFTERNOON', 'NIGHT']);
            $table->foreignId('previous_report_id')->nullable()->constrained('shift_reports')->nullOnDelete();
            $table->text('report_content');
            $table->boolean('is_locked')->default(true);
            $table->timestamp('recorded_at');

            $table->index(['patient_id', 'recorded_at']);
            $table->index('previous_report_id');
        });

        Schema::create('nursing_care_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('diagnosis_id')->constrained('nursing_diagnosis_master')->restrictOnDelete();
            $table->foreignIdFor(User::class, 'nurse_id')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['ACTIVE', 'COMPLETED', 'CANCELLED']);
            $table->date('start_date');
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nursing_care_plans');
        Schema::dropIfExists('shift_reports');
        Schema::dropIfExists('nursing_cares');
        Schema::dropIfExists('nursing_diagnosis_master');
    }
};
