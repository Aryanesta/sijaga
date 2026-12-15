<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->enum('status', ['in_patient', 'discharged'])
                ->default('in_patient')
                ->after('phase_status')
                ->index();
        });

        DB::table('patients')
            ->where('phase_status', 'DISCHARGED')
            ->update(['status' => 'discharged']);

        DB::table('patients')
            ->where('phase_status', '!=', 'DISCHARGED')
            ->update(['status' => 'in_patient']);
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->dropColumn('status');
        });
    }
};
