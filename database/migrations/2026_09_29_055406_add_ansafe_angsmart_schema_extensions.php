<?php

use App\Models\Patient;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('mfs_indicator_master', 'indicator_key')) {
            Schema::table('mfs_indicator_master', function (Blueprint $table): void {
                $table->string('indicator_key', 80)->nullable()->unique()->after('id');
            });
        }

        if (! Schema::hasColumn('mfs_indicator_options', 'option_value')) {
            Schema::table('mfs_indicator_options', function (Blueprint $table): void {
                $table->string('option_value', 80)->nullable()->after('indicator_id');
            });
        }

        if (! Schema::hasColumn('education_videos', 'slug')) {
            Schema::table('education_videos', function (Blueprint $table): void {
                $table->string('slug', 64)->nullable()->unique()->after('id');
            });
        }

        if (! Schema::hasTable('education_video_engagements')) {
            Schema::create('education_video_engagements', function (Blueprint $table): void {
                $table->id();
                $table->foreignIdFor(Patient::class)->constrained()->cascadeOnDelete();
                $table->foreignId('education_video_id')->constrained('education_videos')->cascadeOnDelete();
                $table->enum('viewed_by', ['PATIENT', 'FAMILY']);
                $table->timestamp('recorded_at');
                $table->text('notes')->nullable();

                $table->index(['patient_id', 'education_video_id', 'viewed_by'], 'ev_eng_patient_video_viewer_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('education_video_engagements');

        Schema::table('education_videos', function (Blueprint $table): void {
            $table->dropColumn('slug');
        });

        Schema::table('mfs_indicator_options', function (Blueprint $table): void {
            if (Schema::hasColumn('mfs_indicator_options', 'option_value')) {
                $table->dropColumn('option_value');
            }
        });

        Schema::table('mfs_indicator_master', function (Blueprint $table): void {
            $table->dropColumn('indicator_key');
        });
    }
};
