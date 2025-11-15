<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== ACTUALIZANDO CURSO_ID EN HORARIOS ===\n";

if (! \Illuminate\Support\Facades\Schema::hasColumn('horarios', 'curso')) {
    echo "La columna 'curso' ya no existe. No es necesario ejecutar este script.\n";
    return;
}

$horarios = \App\Models\Horario::whereNull('curso_id')->get();
$actualizados = 0;

foreach ($horarios as $horario) {
    $curso = \App\Models\Curso::where('nombre', $horario->curso)->first();
    if ($curso) {
        $horario->curso_id = $curso->id;
        $horario->save();
        $actualizados++;
        echo "Horario {$horario->id}: {$horario->curso} -> Curso ID {$curso->id}\n";
    } else {
        echo "ADVERTENCIA: No se encontró curso para '{$horario->curso}'\n";
    }
}

echo "\n=== RESUMEN ===\n";
echo "Horarios actualizados: $actualizados\n";
echo "Total horarios: " . \App\Models\Horario::count() . "\n";
echo "Horarios con curso_id: " . \App\Models\Horario::whereNotNull('curso_id')->count() . "\n";