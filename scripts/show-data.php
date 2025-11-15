<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== BASE DE DATOS DEL SISTEMA DE ASISTENCIA ===\n\n";

echo "1. ESPECIALIDADES:\n";
$especialidades = \App\Models\Especialidad::all(['id', 'nombre']);
foreach ($especialidades as $esp) {
    echo "   {$esp->id} - {$esp->nombre}\n";
}

echo "\n2. DOCENTES:\n";
$docentes = \App\Models\Docente::all(['id', 'nombres', 'apellidos', 'especialidad']);
foreach ($docentes as $doc) {
    echo "   {$doc->id} - {$doc->nombres} {$doc->apellidos} (Especialidad: {$doc->especialidad})\n";
}

echo "\n3. CURSOS:\n";
$cursos = \App\Models\Curso::with('especialidad')->get(['id', 'nombre', 'especialidad_id']);
foreach ($cursos as $curso) {
    echo "   {$curso->id} - {$curso->nombre} (Especialidad: {$curso->especialidad->nombre})\n";
}

echo "\n4. USUARIOS:\n";
$usuarios = \App\Models\User::all(['id', 'name', 'email', 'rol']);
foreach ($usuarios as $user) {
    echo "   {$user->id} - {$user->name} ({$user->email}) - Rol: {$user->rol}\n";
}

echo "\n5. ÚLTIMAS ASISTENCIAS:\n";
$asistencias = \App\Models\Asistencia::with(['docente', 'horario.curso'])
    ->orderBy('fecha', 'desc')
    ->limit(5)
    ->get(['id', 'docente_id', 'horario_id', 'fecha', 'estado']);
foreach ($asistencias as $asist) {
    $cursoNombre = $asist->horario?->curso?->nombre ?? $asist->horario?->getAttribute('curso') ?? 'Sin curso';
    echo "   {$asist->fecha} - {$asist->docente->nombres} {$asist->docente->apellidos} - {$cursoNombre} - Estado: {$asist->estado}\n";
}

echo "\n=== RESUMEN ===\n";
echo "Total Usuarios: " . \App\Models\User::count() . "\n";
echo "Total Docentes: " . \App\Models\Docente::count() . "\n";
echo "Total Especialidades: " . \App\Models\Especialidad::count() . "\n";
echo "Total Cursos: " . \App\Models\Curso::count() . "\n";
echo "Total Horarios: " . \App\Models\Horario::count() . "\n";
echo "Total Asistencias: " . \App\Models\Asistencia::count() . "\n";