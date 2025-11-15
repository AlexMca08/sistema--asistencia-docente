<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AsistenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fechas = [
            now()->subDays(2)->format('Y-m-d'),
            now()->subDays(1)->format('Y-m-d'),
            now()->format('Y-m-d')
        ];

        $estados = ['presente', 'ausente', 'tardanza', 'justificado'];
        
        foreach ($fechas as $fecha) {
            // Crear asistencias para algunos docentes
            for ($docenteId = 1; $docenteId <= 5; $docenteId++) {
                if (rand(1, 10) > 2) { // 80% probabilidad de tener registro
                    $estado = $estados[array_rand($estados)];
                    $horaEntrada = null;
                    $horaSalida = null;
                    
                    if ($estado === 'presente' || $estado === 'tardanza') {
                        $horaBase = $estado === 'tardanza' 
                            ? rand(8, 9) . ':' . rand(15, 45) . ':00'  // Llegada tarde
                            : rand(7, 8) . ':' . sprintf('%02d', rand(0, 30)) . ':00'; // Llegada puntual
                        
                        $horaEntrada = $horaBase;
                        
                        // 70% probabilidad de tener hora de salida
                        if (rand(1, 10) > 3) {
                            $horaSalida = rand(16, 18) . ':' . sprintf('%02d', rand(0, 59)) . ':00';
                        }
                    }

                    \App\Models\Asistencia::create([
                        'docente_id' => $docenteId,
                        'horario_id' => rand(1, 10), // Asignar horario aleatorio
                        'fecha' => $fecha,
                        'hora_entrada' => $horaEntrada,
                        'hora_salida' => $horaSalida,
                        'estado' => $estado,
                        'observaciones' => $estado === 'justificado' ? 'Permiso por motivos de salud' : 
                                         ($estado === 'tardanza' ? 'Tráfico en la vía' : null),
                        'ip_registro' => '127.0.0.1',
                        'registrado_por' => 1 // Admin user
                    ]);
                }
            }
        }
    }
}
