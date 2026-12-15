<?php

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_access_tokens', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->timestamp('expired_at');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('family_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('family_access_code', 20)->unique();
            $table->foreignIdFor(User::class, 'registered_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('patient_id');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignIdFor(Patient::class)->nullable()->unique()->after('role_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignIdFor(Patient::class);
        });

        Schema::dropIfExists('family_members');
        Schema::dropIfExists('patient_access_tokens');
    }
};
