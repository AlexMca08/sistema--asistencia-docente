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
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique(); // Identificador único de la configuración
            $table->string('nombre'); // Nombre descriptivo
            $table->text('descripcion')->nullable();
            $table->text('valor'); // Valor de la configuración (JSON para valores complejos)
            $table->enum('tipo', ['string', 'integer', 'boolean', 'json', 'date', 'time'])->default('string');
            $table->string('categoria')->default('general'); // Para agrupar configuraciones
            $table->boolean('es_publica')->default(false); // Si puede ser vista por usuarios normales
            $table->boolean('es_editable')->default(true); // Si puede ser modificada desde la interfaz
            $table->foreignId('modificado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Índices
            $table->index(['categoria', 'es_publica']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
