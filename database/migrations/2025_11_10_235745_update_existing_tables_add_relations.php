<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Actualizar tabla docentes para relacionar con especialidades
        Schema::table('docentes', function (Blueprint $table) {
            $table->foreignId('especialidad_id')->nullable()->after('especialidad')->constrained('especialidades')->onDelete('set null');
        });
        
        // Actualizar tabla horarios para relacionar con cursos
        Schema::table('horarios', function (Blueprint $table) {
            $table->foreignId('curso_id')->nullable()->after('curso')->constrained('cursos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->dropForeign(['especialidad_id']);
            $table->dropColumn('especialidad_id');
        });
        
        Schema::table('horarios', function (Blueprint $table) {
            $table->dropForeign(['curso_id']);
            $table->dropColumn('curso_id');
        });
    }
};
