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
        Schema::create('permisos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docente_id')->constrained('docentes')->onDelete('cascade');
            $table->enum('tipo_permiso', [
                'vacaciones', 
                'licencia_medica', 
                'permiso_personal', 
                'licencia_maternidad', 
                'comision_servicio',
                'capacitacion'
            ]);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->integer('dias_solicitados');
            $table->text('motivo');
            $table->string('documento_sustento')->nullable(); // Ruta al archivo
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->text('observaciones_aprobacion')->nullable();
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->foreignId('solicitado_por')->constrained('users')->onDelete('cascade'); // Quien registra
            $table->timestamps();
            
            // Índices
            $table->index(['docente_id', 'fecha_inicio']);
            $table->index(['estado', 'tipo_permiso']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permisos');
    }
};
