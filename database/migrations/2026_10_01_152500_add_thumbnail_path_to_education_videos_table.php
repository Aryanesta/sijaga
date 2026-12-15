<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('education_videos', function (Blueprint $table): void {
            $table->string('thumbnail_path', 255)->nullable()->after('embed_url');
        });
    }

    public function down(): void
    {
        Schema::table('education_videos', function (Blueprint $table): void {
            $table->dropColumn('thumbnail_path');
        });
    }
};
