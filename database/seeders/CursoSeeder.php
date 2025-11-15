<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cursos = [
            // Cursos de Computación e Informática (especialidad_id = 1)
            [
                'codigo_curso' => 'COMP101',
                'nombre' => 'Fundamentos de Programación',
                'descripcion' => 'Introducción a la programación con lenguajes estructurados',
                'horas_academicas' => 120,
                'creditos' => 4,
                'especialidad_id' => 1,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'COMP201',
                'nombre' => 'Base de Datos',
                'descripcion' => 'Diseño e implementación de bases de datos relacionales',
                'horas_academicas' => 90,
                'creditos' => 3,
                'especialidad_id' => 1,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            
            // Cursos de Administración (especialidad_id = 2)
            [
                'codigo_curso' => 'ADMIN101',
                'nombre' => 'Gestión Empresarial',
                'descripcion' => 'Principios fundamentales de administración de empresas',
                'horas_academicas' => 100,
                'creditos' => 3,
                'especialidad_id' => 2,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'ADMIN201',
                'nombre' => 'Marketing Digital',
                'descripcion' => 'Estrategias de marketing en entornos digitales',
                'horas_academicas' => 80,
                'creditos' => 3,
                'especialidad_id' => 2,
                'modalidad' => 'semipresencial',
                'estado' => 'activo'
            ],
            
            // Cursos de Contabilidad (especialidad_id = 3)
            [
                'codigo_curso' => 'CONT101',
                'nombre' => 'Contabilidad General',
                'descripcion' => 'Principios básicos de contabilidad y registros contables',
                'horas_academicas' => 110,
                'creditos' => 4,
                'especialidad_id' => 3,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'CONT201',
                'nombre' => 'Tributación',
                'descripcion' => 'Sistema tributario peruano y obligaciones fiscales',
                'horas_academicas' => 90,
                'creditos' => 3,
                'especialidad_id' => 3,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            
            // Cursos de Mecánica (especialidad_id = 4)
            [
                'codigo_curso' => 'MECA101',
                'nombre' => 'Mecánica Básica',
                'descripcion' => 'Fundamentos de mecánica automotriz y herramientas',
                'horas_academicas' => 150,
                'creditos' => 5,
                'especialidad_id' => 4,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'MECA301',
                'nombre' => 'Sistemas de Inyección',
                'descripcion' => 'Sistemas de inyección electrónica en vehículos modernos',
                'horas_academicas' => 120,
                'creditos' => 4,
                'especialidad_id' => 4,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            
            // Cursos de Cosmetología (especialidad_id = 5)
            [
                'codigo_curso' => 'COSM101',
                'nombre' => 'Técnicas de Belleza',
                'descripcion' => 'Fundamentos de estética y cuidado de la piel',
                'horas_academicas' => 80,
                'creditos' => 3,
                'especialidad_id' => 5,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'COSM201',
                'nombre' => 'Maquillaje Profesional',
                'descripcion' => 'Técnicas avanzadas de maquillaje para diferentes ocasiones',
                'horas_academicas' => 70,
                'creditos' => 2,
                'especialidad_id' => 5,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ]
        ];

        foreach ($cursos as $curso) {
            \App\Models\Curso::create($curso);
        }
    }
}
