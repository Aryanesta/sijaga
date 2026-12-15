<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shift_reports') && ! Schema::hasColumn('shift_reports', 'outgoing_nurse')) {
            Schema::table('shift_reports', function (Blueprint $table): void {
                $table->string('outgoing_nurse', 120)->nullable()->after('previous_report_id');
                $table->string('incoming_nurse', 120)->nullable()->after('outgoing_nurse');
            });
        }

        if (Schema::hasTable('education_videos') && ! Schema::hasColumn('education_videos', 'updated_at')) {
            Schema::table('education_videos', function (Blueprint $table): void {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            });

            DB::table('education_videos')->update([
                'updated_at' => DB::raw('created_at'),
            ]);
        }

        if (Schema::hasTable('mfs_indicator_options')) {
            Schema::table('mfs_indicator_options', function (Blueprint $table): void {
                if (! $this->indexExists('mfs_indicator_options', 'mfs_indicator_options_indicator_option_value_unique')) {
                    $table->unique(['indicator_id', 'option_value'], 'mfs_indicator_options_indicator_option_value_unique');
                }
            });
        }

        if (Schema::hasTable('education_video_engagements') && ! Schema::hasColumn('education_video_engagements', 'patient_admission_id')) {
            Schema::table('education_video_engagements', function (Blueprint $table): void {
                $table->foreignId('patient_admission_id')
                    ->nullable()
                    ->after('patient_id')
                    ->constrained('patient_admissions')
                    ->cascadeOnDelete();
                $table->index('patient_admission_id');
            });
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        $indexes = Schema::getConnection()->getSchemaBuilder()->getIndexes($table);

        foreach ($indexes as $definition) {
            if (($definition['name'] ?? '') === $index) {
                return true;
            }
        }

        return false;
    }

    public function down(): void
    {
        if (Schema::hasTable('education_video_engagements') && Schema::hasColumn('education_video_engagements', 'patient_admission_id')) {
            Schema::table('education_video_engagements', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('patient_admission_id');
            });
        }

        if (Schema::hasTable('mfs_indicator_options')) {
            Schema::table('mfs_indicator_options', function (Blueprint $table): void {
                $table->dropUnique('mfs_indicator_options_indicator_option_value_unique');
            });
        }

        if (Schema::hasTable('education_videos') && Schema::hasColumn('education_videos', 'updated_at')) {
            Schema::table('education_videos', function (Blueprint $table): void {
                $table->dropColumn('updated_at');
            });
        }

        if (Schema::hasTable('shift_reports')) {
            Schema::table('shift_reports', function (Blueprint $table): void {
                $table->dropColumn(['outgoing_nurse', 'incoming_nurse']);
            });
        }
    }
};
