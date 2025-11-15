<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Especialidad;
use App\Models\Docente;
use App\Models\Curso;
use App\Models\Horario;
use App\Models\Asistencia;
use App\Models\Configuracion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios del sistema
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@cetpro.edu.pe',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'rol' => 'administrador',
        ]);

        $coordinador = User::create([
            'name' => 'Coordinador Académico',
            'email' => 'coordinador@cetpro.edu.pe',
            'email_verified_at' => now(),
            'password' => Hash::make('coord123'),
            'rol' => 'coordinador',
        ]);

        $secretaria = User::create([
            'name' => 'Secretaria',
            'email' => 'secretaria@cetpro.edu.pe',
            'email_verified_at' => now(),
            'password' => Hash::make('secret123'),
            'rol' => 'secretaria',
        ]);

        // Crear especialidades
        $especialidades = [
            [
                'codigo_especialidad' => 'COMP001', 
                'nombre' => 'Computación e Informática', 
                'descripcion' => 'Especialidad en tecnologías de información y desarrollo de software',
                'duracion_meses' => 18,
                'titulo_otorgado' => 'Técnico en Computación e Informática',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 1440,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'ELEC001', 
                'nombre' => 'Electricidad Industrial', 
                'descripcion' => 'Especialidad en instalaciones y sistemas eléctricos industriales',
                'duracion_meses' => 18,
                'titulo_otorgado' => 'Técnico en Electricidad Industrial',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 1440,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'MECA001', 
                'nombre' => 'Mecánica Automotriz', 
                'descripcion' => 'Especialidad en mantenimiento y reparación de vehículos automotores',
                'duracion_meses' => 20,
                'titulo_otorgado' => 'Técnico en Mecánica Automotriz',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 1600,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'GAST001', 
                'nombre' => 'Gastronomía', 
                'descripcion' => 'Especialidad en artes culinarias y administración gastronómica',
                'duracion_meses' => 16,
                'titulo_otorgado' => 'Técnico en Gastronomía',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 1280,
                'estado' => 'activo'
            ],
            [
                'codigo_especialidad' => 'COSM001', 
                'nombre' => 'Cosmetología', 
                'descripcion' => 'Especialidad en belleza integral y cuidado personal',
                'duracion_meses' => 14,
                'titulo_otorgado' => 'Técnico en Cosmetología',
                'nivel' => 'tecnico',
                'requiere_practicas' => true,
                'horas_totales' => 1120,
                'estado' => 'activo'
            ],
        ];

        foreach ($especialidades as $especialidad) {
            Especialidad::create($especialidad);
        }

        // Crear docentes
        $docentes = [
            [
                'codigo_docente' => 'DOC001',
                'dni' => '12345678', 
                'nombres' => 'María González', 
                'apellidos' => 'López Rivera', 
                'email' => 'maria.gonzalez@cetpro.edu.pe', 
                'telefono' => '987654321', 
                'direccion' => 'Av. Principal 123', 
                'especialidad' => 'Computación e Informática', 
                'especialidad_id' => 1,
                'fecha_ingreso' => '2023-01-15',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC002',
                'dni' => '23456789', 
                'nombres' => 'Carlos Rodríguez', 
                'apellidos' => 'Pérez Sánchez', 
                'email' => 'carlos.rodriguez@cetpro.edu.pe', 
                'telefono' => '987654322', 
                'direccion' => 'Jr. Secundario 456', 
                'especialidad' => 'Electricidad Industrial', 
                'especialidad_id' => 2,
                'fecha_ingreso' => '2023-02-20',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC003',
                'dni' => '34567890', 
                'nombres' => 'Ana Torres', 
                'apellidos' => 'Silva Morales', 
                'email' => 'ana.torres@cetpro.edu.pe', 
                'telefono' => '987654323', 
                'direccion' => 'Calle Tercera 789', 
                'especialidad' => 'Mecánica Automotriz', 
                'especialidad_id' => 3,
                'fecha_ingreso' => '2023-03-10',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC004',
                'dni' => '45678901', 
                'nombres' => 'Luis Mendoza', 
                'apellidos' => 'García Vargas', 
                'email' => 'luis.mendoza@cetpro.edu.pe', 
                'telefono' => '987654324', 
                'direccion' => 'Av. Cuarta 012', 
                'especialidad' => 'Gastronomía', 
                'especialidad_id' => 4,
                'fecha_ingreso' => '2023-04-05',
                'estado' => 'activo'
            ],
            [
                'codigo_docente' => 'DOC005',
                'dni' => '56789012', 
                'nombres' => 'Carmen Vega', 
                'apellidos' => 'Morales Castro', 
                'email' => 'carmen.vega@cetpro.edu.pe', 
                'telefono' => '987654325', 
                'direccion' => 'Jr. Quinta 345', 
                'especialidad' => 'Cosmetología', 
                'especialidad_id' => 5,
                'fecha_ingreso' => '2023-05-12',
                'estado' => 'activo'
            ],
        ];

        foreach ($docentes as $docenteData) {
            Docente::create($docenteData);
        }

        // Crear cursos
        $cursos = [
            [
                'codigo_curso' => 'PROG-WEB-001', 
                'nombre' => 'Programación Web', 
                'descripcion' => 'Desarrollo de aplicaciones web con HTML, CSS, JavaScript y PHP',
                'horas_academicas' => 96, 
                'creditos' => 4, 
                'especialidad_id' => 1,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'BD-001', 
                'nombre' => 'Base de Datos', 
                'descripcion' => 'Diseño y administración de bases de datos relacionales',
                'horas_academicas' => 72, 
                'creditos' => 3, 
                'especialidad_id' => 1,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'INST-ELEC-001', 
                'nombre' => 'Instalaciones Eléctricas', 
                'descripcion' => 'Instalaciones eléctricas domiciliarias e industriales',
                'horas_academicas' => 96, 
                'creditos' => 4, 
                'especialidad_id' => 2,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'MOTOR-001', 
                'nombre' => 'Motores de Combustión', 
                'descripcion' => 'Diagnóstico y reparación de motores a gasolina y diésel',
                'horas_academicas' => 96, 
                'creditos' => 4, 
                'especialidad_id' => 3,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'COC-INT-001', 
                'nombre' => 'Cocina Internacional', 
                'descripcion' => 'Técnicas culinarias de diferentes culturas gastronómicas',
                'horas_academicas' => 80, 
                'creditos' => 3, 
                'especialidad_id' => 4,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
            [
                'codigo_curso' => 'TEC-CORTE-001', 
                'nombre' => 'Técnicas de Corte', 
                'descripcion' => 'Técnicas avanzadas de corte de cabello y peinado',
                'horas_academicas' => 72, 
                'creditos' => 3, 
                'especialidad_id' => 5,
                'modalidad' => 'presencial',
                'estado' => 'activo'
            ],
        ];

        foreach ($cursos as $curso) {
            Curso::create($curso);
        }

        // Crear horarios
        $horarios = [
            ['docente_id' => 1, 'curso_id' => 1, 'dia_semana' => 'lunes', 'hora_entrada' => '08:00', 'hora_salida' => '11:00', 'aula' => 'Lab-01', 'turno' => 'mañana'],
            ['docente_id' => 1, 'curso_id' => 2, 'dia_semana' => 'miercoles', 'hora_entrada' => '14:00', 'hora_salida' => '17:00', 'aula' => 'Lab-02', 'turno' => 'tarde'],
            ['docente_id' => 2, 'curso_id' => 3, 'dia_semana' => 'martes', 'hora_entrada' => '08:00', 'hora_salida' => '11:00', 'aula' => 'Taller-A', 'turno' => 'mañana'],
            ['docente_id' => 3, 'curso_id' => 4, 'dia_semana' => 'jueves', 'hora_entrada' => '09:00', 'hora_salida' => '12:00', 'aula' => 'Taller-B', 'turno' => 'mañana'],
            ['docente_id' => 4, 'curso_id' => 5, 'dia_semana' => 'viernes', 'hora_entrada' => '10:00', 'hora_salida' => '13:00', 'aula' => 'Cocina-01', 'turno' => 'mañana'],
            ['docente_id' => 5, 'curso_id' => 6, 'dia_semana' => 'lunes', 'hora_entrada' => '14:00', 'hora_salida' => '17:00', 'aula' => 'Salón-C', 'turno' => 'tarde'],
        ];

        foreach ($horarios as $horario) {
            Horario::create($horario);
        }

        // Crear algunas asistencias de ejemplo (últimos 7 días)
        $fechas = [];
        for ($i = 6; $i >= 0; $i--) {
            $fechas[] = Carbon::now()->subDays($i);
        }

        foreach ($fechas as $fecha) {
            foreach (range(1, 5) as $docenteId) {
                // 90% de probabilidad de asistencia
                if (rand(1, 10) <= 9) {
                    $horaEntrada = $fecha->copy()->setTime(8, rand(0, 15)); // Entre 8:00 y 8:15
                    $horaSalida = $fecha->copy()->setTime(17, rand(0, 30)); // Entre 17:00 y 17:30
                    
                    Asistencia::create([
                        'docente_id' => $docenteId,
                        'fecha' => $fecha->format('Y-m-d'),
                        'hora_entrada' => $horaEntrada,
                        'hora_salida' => $horaSalida,
                        'estado' => 'presente',
                        'observaciones' => rand(1, 10) <= 2 ? 'Llegó con algunos minutos de retraso' : null,
                    ]);
                }
            }
        }

        // Configuraciones del sistema
        Configuracion::create([
            'clave' => 'horario_inicio',
            'nombre' => 'Hora de Inicio de Clases',
            'valor' => '08:00',
            'descripcion' => 'Hora de inicio de clases en el CETPRO',
            'tipo' => 'time',
            'categoria' => 'horarios',
            'es_publica' => true,
            'es_editable' => true,
            'modificado_por' => 1
        ]);

        Configuracion::create([
            'clave' => 'horario_fin',
            'nombre' => 'Hora de Fin de Clases',
            'valor' => '17:00',
            'descripcion' => 'Hora de fin de clases en el CETPRO',
            'tipo' => 'time',
            'categoria' => 'horarios',
            'es_publica' => true,
            'es_editable' => true,
            'modificado_por' => 1
        ]);

        Configuracion::create([
            'clave' => 'tolerancia_entrada',
            'nombre' => 'Tolerancia de Entrada',
            'valor' => '15',
            'descripcion' => 'Minutos de tolerancia para la entrada de docentes',
            'tipo' => 'integer',
            'categoria' => 'asistencia',
            'es_publica' => false,
            'es_editable' => true,
            'modificado_por' => 1
        ]);

        Configuracion::create([
            'clave' => 'nombre_institucion',
            'nombre' => 'Nombre de la Institución',
            'valor' => 'CETPRO "Nuestra Señora del Carmen"',
            'descripcion' => 'Nombre oficial de la institución educativa',
            'tipo' => 'string',
            'categoria' => 'general',
            'es_publica' => true,
            'es_editable' => true,
            'modificado_por' => 1
        ]);

        $this->command->info('Base de datos poblada exitosamente!');
        $this->command->info('Usuarios creados:');
        $this->command->info('- admin@cetpro.edu.pe / admin123 (Administrador)');
        $this->command->info('- coordinador@cetpro.edu.pe / coord123 (Coordinador)');
        $this->command->info('- secretaria@cetpro.edu.pe / secret123 (Secretaria)');
    }
}
