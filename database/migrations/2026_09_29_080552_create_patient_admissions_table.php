<?php

use App\Models\Patient;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_admissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignIdFor(Patient::class)->constrained()->cascadeOnDelete();
            $table->enum('status', ['active', 'closed'])->index();
            $table->timestamp('admitted_at');
            $table->timestamp('closed_at')->nullable();
            $table->string('room_bed', 20)->nullable();
            $table->text('diagnosis')->nullable();
            $table->string('procedure_type', 150)->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
            $table->index('closed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_admissions');
    }
};
