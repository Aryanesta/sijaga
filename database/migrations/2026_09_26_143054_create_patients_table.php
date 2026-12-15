<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('medical_record_no', 30)->unique();
            $table->string('name', 150);
            $table->date('date_of_birth');
            $table->enum('gender', ['M', 'F']);
            $table->string('room_bed', 20)->nullable();
            $table->text('diagnosis')->nullable();
            $table->string('procedure_type', 150)->nullable();
            $table->enum('phase_status', [
                'PRE_OP',
                'INTRA_OP',
                'POST_OP',
                'INPATIENT_CARE',
                'DISCHARGED',
            ])->index();
            $table->dateTime('surgery_schedule')->nullable();
            $table->foreignIdFor(User::class, 'created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
