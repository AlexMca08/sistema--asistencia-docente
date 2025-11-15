<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== ACTUALIZANDO ESPECIALIDAD_ID EN DOCENTES ===\n";

$docentes = \App\Models\Docente::whereNull('especialidad_id')->get();
$actualizados = 0;

foreach ($docentes as $docente) {
    $especialidad = \App\Models\Especialidad::where('nombre', $docente->especialidad)->first();
    if ($especialidad) {
        $docente->especialidad_id = $especialidad->id;
        $docente->save();
        $actualizados++;
        echo "Docente {$docente->id}: {$docente->nombres} {$docente->apellidos} -> Especialidad ID {$especialidad->id} ({$especialidad->nombre})\n";
    } else {
        echo "ADVERTENCIA: No se encontró especialidad para '{$docente->especialidad}'\n";
    }
}

echo "\n=== RESUMEN ===\n";
echo "Docentes actualizados: $actualizados\n";
echo "Total docentes: " . \App\Models\Docente::count() . "\n";
echo "Docentes con especialidad_id: " . \App\Models\Docente::whereNotNull('especialidad_id')->count() . "\n";