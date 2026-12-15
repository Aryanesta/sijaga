<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('nursing_care_plans');
        Schema::dropIfExists('nursing_diagnosis_master');
    }

    public function down(): void
    {
        // Intentionally empty — tables removed with nursing diagnosis feature.
    }
};
