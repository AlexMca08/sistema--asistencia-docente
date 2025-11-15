<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curso;

class HorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $horarios = [
            // Docente 1 - María Elena García
            [
                'docente_id' => 1,
                'dia_semana' => 'lunes',
                'hora_entrada' => '08:00:00',
                'hora_salida' => '12:00:00',
                'curso_nombre' => 'Fundamentos de Programación',
                'aula' => 'Lab Computo 1',
                'turno' => 'mañana',
                'estado' => 'activo'
            ],
            [
                'docente_id' => 1,
                'dia_semana' => 'miercoles',
                'hora_entrada' => '14:00:00',
                'hora_salida' => '18:00:00',
                'curso_nombre' => 'Base de Datos',
                'aula' => 'Lab Computo 2',
                'turno' => 'tarde',
                'estado' => 'activo'
            ],
            // Docente 2 - Carlos Alberto López
            [
                'docente_id' => 2,
                'dia_semana' => 'martes',
                'hora_entrada' => '08:00:00',
                'hora_salida' => '12:00:00',
                'curso_nombre' => 'Gestión Empresarial',
                'aula' => 'Aula 201',
                'turno' => 'mañana',
                'estado' => 'activo'
            ],
            [
                'docente_id' => 2,
                'dia_semana' => 'jueves',
                'hora_entrada' => '15:00:00',
                'hora_salida' => '19:00:00',
                'curso_nombre' => 'Marketing Digital',
                'aula' => 'Aula 202',
                'turno' => 'tarde',
                'estado' => 'activo'
            ],
            // Docente 3 - Ana Sofía Vásquez
            [
                'docente_id' => 3,
                'dia_semana' => 'lunes',
                'hora_entrada' => '14:00:00',
                'hora_salida' => '18:00:00',
                'curso_nombre' => 'Contabilidad General',
                'aula' => 'Aula 301',
                'turno' => 'tarde',
                'estado' => 'activo'
            ],
            [
                'docente_id' => 3,
                'dia_semana' => 'viernes',
                'hora_entrada' => '08:00:00',
                'hora_salida' => '12:00:00',
                'curso_nombre' => 'Tributación',
                'aula' => 'Aula 301',
                'turno' => 'mañana',
                'estado' => 'activo'
            ],
            // Docente 4 - Roberto Fernández
            [
                'docente_id' => 4,
                'dia_semana' => 'martes',
                'hora_entrada' => '15:00:00',
                'hora_salida' => '19:00:00',
                'curso_nombre' => 'Mecánica Básica',
                'aula' => 'Taller Mecánica',
                'turno' => 'tarde',
                'estado' => 'activo'
            ],
            [
                'docente_id' => 4,
                'dia_semana' => 'sabado',
                'hora_entrada' => '08:00:00',
                'hora_salida' => '14:00:00',
                'curso_nombre' => 'Sistemas de Inyección',
                'aula' => 'Taller Mecánica',
                'turno' => 'mañana',
                'estado' => 'activo'
            ],
            // Docente 5 - Patricia Ramírez
            [
                'docente_id' => 5,
                'dia_semana' => 'miercoles',
                'hora_entrada' => '09:00:00',
                'hora_salida' => '13:00:00',
                'curso_nombre' => 'Técnicas de Belleza',
                'aula' => 'Salon de Belleza',
                'turno' => 'mañana',
                'estado' => 'activo'
            ],
            [
                'docente_id' => 5,
                'dia_semana' => 'viernes',
                'hora_entrada' => '14:00:00',
                'hora_salida' => '18:00:00',
                'curso_nombre' => 'Maquillaje Profesional',
                'aula' => 'Salon de Belleza',
                'turno' => 'tarde',
                'estado' => 'activo'
            ]
        ];

        foreach ($horarios as $horario) {
            $curso = Curso::firstWhere('nombre', $horario['curso_nombre']);

            \App\Models\Horario::create([
                'docente_id' => $horario['docente_id'],
                'curso_id' => $curso?->id,
                'dia_semana' => $horario['dia_semana'],
                'hora_entrada' => $horario['hora_entrada'],
                'hora_salida' => $horario['hora_salida'],
                'aula' => $horario['aula'],
                'turno' => $horario['turno'],
                'estado' => $horario['estado'],
            ]);
        }
    }
}
