<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('specialty', 150);
            $table->json('practice_schedule')->nullable();
            $table->string('photo_url', 255)->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('testimonials', function (Blueprint $table): void {
            $table->id();
            $table->string('patient_name', 150);
            $table->text('testimonial_text');
            $table->unsignedTinyInteger('rating');
            $table->boolean('is_published')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('partners', function (Blueprint $table): void {
            $table->id();
            $table->string('partner_name', 150);
            $table->string('logo_url', 255)->nullable();
            $table->text('description')->nullable();
        });

        Schema::create('landing_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('section_key', 50)->unique();
            $table->string('title', 200);
            $table->text('content');
            $table->foreignIdFor(User::class, 'updated_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_contents');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('doctors');
    }
};
