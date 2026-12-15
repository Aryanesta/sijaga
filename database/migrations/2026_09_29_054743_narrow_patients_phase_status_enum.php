<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('patients')
            ->whereIn('phase_status', ['PRE_OP', 'INTRA_OP', 'POST_OP'])
            ->update(['phase_status' => 'INPATIENT_CARE']);

        Schema::table('patients', function (Blueprint $table): void {
            $table->enum('phase_status', [
                'INPATIENT_CARE',
                'DISCHARGED',
            ])->change();
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->enum('phase_status', [
                'PRE_OP',
                'INTRA_OP',
                'POST_OP',
                'INPATIENT_CARE',
                'DISCHARGED',
            ])->change();
        });

        DB::table('patients')
            ->where('phase_status', 'INPATIENT_CARE')
            ->update(['phase_status' => 'PRE_OP']);
    }
};
