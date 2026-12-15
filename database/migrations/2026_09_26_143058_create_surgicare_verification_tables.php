<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_item_master', function (Blueprint $table): void {
            $table->id();
            $table->enum('type', ['PRE_OP', 'POST_OP']);
            $table->string('item_name', 200);
            $table->unsignedInteger('sort_order');
            $table->boolean('is_active')->default(true);
        });

        Schema::create('preop_verifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'nurse_id')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['DRAFT', 'COMPLETED']);
            $table->text('notes')->nullable();
            $table->timestamp('recorded_at');

            $table->index(['patient_id', 'status']);
        });

        Schema::create('preop_verification_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('preop_verification_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_master_id')->constrained('verification_item_master')->restrictOnDelete();
            $table->boolean('is_checked')->default(false);
            $table->string('item_note', 255)->nullable();

            $table->unique(['preop_verification_id', 'item_master_id'], 'preop_verification_item_unique');
        });

        Schema::create('postop_verifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'nurse_id')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['DRAFT', 'COMPLETED']);
            $table->text('notes')->nullable();
            $table->timestamp('recorded_at');

            $table->index(['patient_id', 'status']);
        });

        Schema::create('postop_verification_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('postop_verification_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_master_id')->constrained('verification_item_master')->restrictOnDelete();
            $table->boolean('is_checked')->default(false);
            $table->string('item_note', 255)->nullable();

            $table->unique(['postop_verification_id', 'item_master_id'], 'postop_verification_item_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postop_verification_details');
        Schema::dropIfExists('postop_verifications');
        Schema::dropIfExists('preop_verification_details');
        Schema::dropIfExists('preop_verifications');
        Schema::dropIfExists('verification_item_master');
    }
};
