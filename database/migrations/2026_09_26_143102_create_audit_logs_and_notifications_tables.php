<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignIdFor(User::class)->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 100);
            $table->string('entity_name', 100);
            $table->unsignedBigInteger('entity_id');
            $table->json('detail')->nullable();
            $table->string('ip_address', 45);
            $table->timestamp('recorded_at');

            $table->index(['entity_name', 'entity_id']);
            $table->index('recorded_at');
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignIdFor(User::class)->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', [
                'GUIDE_NOT_READ_ALERT',
                'PATIENT_GUIDE_CHECKLIST_COMPLETED',
                'PATIENT_QUIZ_SUBMITTED',
                'INFO',
            ]);
            $table->string('title', 150);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('audit_logs');
    }
};
