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
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_curso')->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('horas_academicas');
            $table->integer('creditos');
            $table->unsignedBigInteger('especialidad_id');
            $table->enum('modalidad', ['presencial', 'virtual', 'semipresencial'])->default('presencial');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->json('prerequisitos')->nullable(); // Cursos previos requeridos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
