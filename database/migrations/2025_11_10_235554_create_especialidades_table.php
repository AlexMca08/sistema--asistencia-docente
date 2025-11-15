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
        Schema::create('especialidades', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_especialidad')->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('duracion_meses'); // Duración en meses
            $table->string('titulo_otorgado');
            $table->enum('nivel', ['basico', 'medio', 'tecnico'])->default('tecnico');
            $table->boolean('requiere_practicas')->default(true);
            $table->integer('horas_totales');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('especialidades');
    }
};
