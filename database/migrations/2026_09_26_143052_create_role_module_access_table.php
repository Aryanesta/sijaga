<?php

use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_module_access', function (Blueprint $table): void {
            $table->id();
            $table->foreignIdFor(Role::class)->constrained()->cascadeOnDelete();
            $table->enum('module', ['SURGICARE', 'ANGSMART', 'ANSAFE', 'LANDING_ADMIN']);
            $table->enum('access_level', ['NONE', 'VIEW', 'VIEW_INPUT', 'FULL']);
            $table->unique(['role_id', 'module']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_module_access');
    }
};
