<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Especialidad;

class DocenteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $docentes = [
            [
                'codigo_docente' => 'DOC001',
                'dni' => '12345678',
                'nombres' => 'María Elena',
                'apellidos' => 'García Rodríguez',
                'email' => 'maria.garcia@cetpro.edu.pe',
                'telefono' => '987654321',
                'especialidad_nombre' => 'Computación e Informática',
                'direccion' => 'Av. Los Pinos 123, Lima',
                'fecha_ingreso' => '2020-01-15',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC002',
                'dni' => '23456789',
                'nombres' => 'Carlos Alberto',
                'apellidos' => 'López Mendoza',
                'email' => 'carlos.lopez@cetpro.edu.pe',
                'telefono' => '987654322',
                'especialidad_nombre' => 'Administración de Empresas',
                'direccion' => 'Jr. Las Flores 456, Lima',
                'fecha_ingreso' => '2019-03-10',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC003',
                'dni' => '34567890',
                'nombres' => 'Ana Sofía',
                'apellidos' => 'Vásquez Torres',
                'email' => 'ana.vasquez@cetpro.edu.pe',
                'telefono' => '987654323',
                'especialidad_nombre' => 'Contabilidad',
                'direccion' => 'Calle Los Jazmines 789, Lima',
                'fecha_ingreso' => '2021-08-20',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC004',
                'dni' => '45678901',
                'nombres' => 'Roberto',
                'apellidos' => 'Fernández Silva',
                'email' => 'roberto.fernandez@cetpro.edu.pe',
                'telefono' => '987654324',
                'especialidad_nombre' => 'Mecánica Automotriz',
                'direccion' => 'Av. Industrial 321, Lima',
                'fecha_ingreso' => '2018-05-12',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC005',
                'dni' => '56789012',
                'nombres' => 'Patricia',
                'apellidos' => 'Ramírez Castro',
                'email' => 'patricia.ramirez@cetpro.edu.pe',
                'telefono' => '987654325',
                'especialidad_nombre' => 'Cosmetología',
                'direccion' => 'Jr. La Paz 654, Lima',
                'fecha_ingreso' => '2022-02-28',
                'estado' => 'activo'
            ]
        ];

        foreach ($docentes as $docente) {
            $especialidad = Especialidad::firstWhere('nombre', $docente['especialidad_nombre']);

            \App\Models\Docente::create([
                'codigo_docente' => $docente['codigo_docente'],
                'dni' => $docente['dni'],
                'nombres' => $docente['nombres'],
                'apellidos' => $docente['apellidos'],
                'email' => $docente['email'],
                'telefono' => $docente['telefono'],
                'estado' => $docente['estado'],
                'especialidad' => $docente['especialidad_nombre'],
                'especialidad_id' => $especialidad?->id,
                'direccion' => $docente['direccion'],
                'fecha_ingreso' => $docente['fecha_ingreso'],
            ]);
        }
    }
}
