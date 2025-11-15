<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EspecialidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $especialidades = [
            [
                'codigo_especialidad' => 'COMP001',
                'nombre' => 'Computación e Informática',
                'descripcion' => 'Especialidad técnica en desarrollo de software, redes y sistemas informáticos',
                'duracion_meses' => 36,
                'titulo_otorgado' => 'Técnico en Computación e Informática',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 3000,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'ADMIN001',
                'nombre' => 'Administración de Empresas',
                'descripcion' => 'Formación en gestión empresarial, recursos humanos y administración',
                'duracion_meses' => 30,
                'titulo_otorgado' => 'Técnico en Administración de Empresas',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 2800,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'CONT001',
                'nombre' => 'Contabilidad',
                'descripcion' => 'Especialidad en contabilidad, tributación y finanzas empresariales',
                'duracion_meses' => 32,
                'titulo_otorgado' => 'Técnico en Contabilidad',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 2900,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'MECA001',
                'nombre' => 'Mecánica Automotriz',
                'descripcion' => 'Técnica en reparación y mantenimiento de vehículos automotores',
                'duracion_meses' => 42,
                'titulo_otorgado' => 'Técnico en Mecánica Automotriz',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 3500,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'COSM001',
                'nombre' => 'Cosmetología',
                'descripcion' => 'Especialidad en técnicas de belleza, estética y cuidado personal',
                'duracion_meses' => 24,
                'titulo_otorgado' => 'Técnico en Cosmetología',
                'nivel' => 'medio',
                'requiere_practicas' => true,
                'horas_totales' => 2000,
                'estado' => 'activo'
            ]
        ];

        foreach ($especialidades as $especialidad) {
            \App\Models\Especialidad::create($especialidad);
        }
    }
}
