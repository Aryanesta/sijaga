<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mfs_indicator_master', function (Blueprint $table): void {
            $table->boolean('is_active')->default(true)->after('sort_order');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('mfs_indicator_master', function (Blueprint $table): void {
            $table->dropIndex(['is_active']);
            $table->dropColumn('is_active');
        });
    }
};
