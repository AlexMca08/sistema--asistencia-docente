<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== HORARIOS ACTUALES ===\n";
$horarios = \App\Models\Horario::all(['id', 'curso', 'docente_id', 'dia_semana']);
foreach ($horarios as $h) {
    echo "Horario {$h->id}: {$h->curso} - {$h->dia_semana} (Docente: {$h->docente_id})\n";
}

echo "\n=== CURSOS DISPONIBLES ===\n";
$cursos = \App\Models\Curso::all(['id', 'nombre']);
foreach ($cursos as $c) {
    echo "Curso {$c->id}: {$c->nombre}\n";
}