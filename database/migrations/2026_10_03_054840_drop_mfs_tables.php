<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('mfs_assessment_details');
        Schema::dropIfExists('mfs_assessments');
        Schema::dropIfExists('mfs_indicator_options');
        Schema::dropIfExists('mfs_indicator_master');
    }

    public function down(): void
    {
        throw new RuntimeException('MFS tables cannot be restored from this migration.');
    }
};
