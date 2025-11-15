<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configuraciones = [
            [
                'clave' => 'cetpro_nombre',
                'nombre' => 'Nombre del CETPRO',
                'descripcion' => 'Nombre oficial de la institución educativa',
                'valor' => 'Centro de Educación Técnico Productiva San Martín',
                'tipo' => 'string',
                'categoria' => 'institucional',
                'es_publica' => true,
                'es_editable' => true,
                'modificado_por' => 1
            ],
            [
                'clave' => 'cetpro_direccion',
                'nombre' => 'Dirección del CETPRO',
                'descripcion' => 'Dirección física de la institución',
                'valor' => 'Av. Educación 123, Lima - Perú',
                'tipo' => 'string',
                'categoria' => 'institucional',
                'es_publica' => true,
                'es_editable' => true,
                'modificado_por' => 1
            ],
            [
                'clave' => 'horario_tolerancia_minutos',
                'nombre' => 'Tolerancia para tardanza',
                'descripcion' => 'Minutos de tolerancia para considerar tardanza en lugar de falta',
                'valor' => '15',
                'tipo' => 'integer',
                'categoria' => 'asistencia',
                'es_publica' => false,
                'es_editable' => true,
                'modificado_por' => 1
            ],
            [
                'clave' => 'backup_automatico',
                'nombre' => 'Backup Automático',
                'descripcion' => 'Activar o desactivar backup automático de la base de datos',
                'valor' => 'true',
                'tipo' => 'boolean',
                'categoria' => 'sistema',
                'es_publica' => false,
                'es_editable' => true,
                'modificado_por' => 1
            ],
            [
                'clave' => 'periodo_academico_actual',
                'nombre' => 'Período Académico Actual',
                'descripcion' => 'Período académico vigente',
                'valor' => '2025-II',
                'tipo' => 'string',
                'categoria' => 'academico',
                'es_publica' => true,
                'es_editable' => true,
                'modificado_por' => 1
            ],
            [
                'clave' => 'email_notificaciones',
                'nombre' => 'Email para Notificaciones',
                'descripcion' => 'Dirección de email para recibir notificaciones del sistema',
                'valor' => 'admin@cetpro.edu.pe',
                'tipo' => 'string',
                'categoria' => 'notificaciones',
                'es_publica' => false,
                'es_editable' => true,
                'modificado_por' => 1
            ],
            [
                'clave' => 'horas_minimas_docente',
                'nombre' => 'Horas Mínimas de Docente',
                'descripcion' => 'Número mínimo de horas que debe trabajar un docente por semana',
                'valor' => '20',
                'tipo' => 'integer',
                'categoria' => 'docentes',
                'es_publica' => false,
                'es_editable' => true,
                'modificado_por' => 1
            ],
            [
                'clave' => 'version_sistema',
                'nombre' => 'Versión del Sistema',
                'descripcion' => 'Versión actual del sistema de asistencia',
                'valor' => '1.0.0',
                'tipo' => 'string',
                'categoria' => 'sistema',
                'es_publica' => true,
                'es_editable' => false,
                'modificado_por' => 1
            ]
        ];

        foreach ($configuraciones as $config) {
            \App\Models\Configuracion::create($config);
        }
    }
}
