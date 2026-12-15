<?php

use App\Support\Integration\PatientAdmissionBackfill;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var list<string>
     */
    private array $tablesWithPatientId = [
        'patient_guide_logs',
        'patient_family_question_notes',
        'patient_guide_quiz_attempts',
        'family_support_checklist_answers',
        'preop_verifications',
        'postop_verifications',
        'nursing_cares',
        'shift_reports',
        'nursing_care_plans',
        'mfs_assessments',
    ];

    public function up(): void
    {
        foreach ($this->tablesWithPatientId as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint): void {
                $blueprint->foreignId('patient_admission_id')
                    ->nullable()
                    ->after('patient_id')
                    ->constrained('patient_admissions')
                    ->cascadeOnDelete();
                $blueprint->index('patient_admission_id');
            });
        }

        PatientAdmissionBackfill::run();

        if (Schema::hasTable('patient_guide_logs')) {
            Schema::table('patient_guide_logs', function (Blueprint $table): void {
                $table->index('patient_id', 'patient_guide_logs_patient_id_index');
            });

            Schema::table('patient_guide_logs', function (Blueprint $table): void {
                $table->dropUnique('patient_guide_logs_patient_type_unique');
                $table->unique(['patient_admission_id', 'guide_type'], 'patient_guide_logs_admission_type_unique');
            });
        }

        if (Schema::hasTable('patient_family_question_notes')) {
            Schema::table('patient_family_question_notes', function (Blueprint $table): void {
                $table->index('patient_id', 'patient_family_question_notes_patient_id_index');
            });

            Schema::table('patient_family_question_notes', function (Blueprint $table): void {
                $table->dropUnique(['patient_id']);
                $table->unique('patient_admission_id', 'patient_family_notes_admission_unique');
            });
        }

        if (Schema::hasTable('family_support_checklist_answers')) {
            Schema::table('family_support_checklist_answers', function (Blueprint $table): void {
                $table->dropUnique('fsca_patient_support_item_unique');
                $table->unique(
                    ['patient_admission_id', 'support_item_id'],
                    'fsca_admission_support_item_unique',
                );
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('family_support_checklist_answers')) {
            Schema::table('family_support_checklist_answers', function (Blueprint $table): void {
                $table->dropUnique('fsca_admission_support_item_unique');
                $table->unique(['patient_id', 'support_item_id'], 'fsca_patient_support_item_unique');
            });
        }

        if (Schema::hasTable('patient_family_question_notes')) {
            Schema::table('patient_family_question_notes', function (Blueprint $table): void {
                $table->dropUnique('patient_family_notes_admission_unique');
                $table->unique('patient_id');
            });
        }

        if (Schema::hasTable('patient_guide_logs')) {
            Schema::table('patient_guide_logs', function (Blueprint $table): void {
                $table->dropUnique('patient_guide_logs_admission_type_unique');
                $table->unique(['patient_id', 'guide_type'], 'patient_guide_logs_patient_type_unique');
            });
        }

        foreach (array_reverse($this->tablesWithPatientId) as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint): void {
                $blueprint->dropConstrainedForeignId('patient_admission_id');
            });
        }
    }
};
