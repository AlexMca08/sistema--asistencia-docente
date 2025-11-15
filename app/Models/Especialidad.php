<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    /** @use HasFactory<\Database\Factories\EspecialidadFactory> */
    use HasFactory;

    protected $table = 'especialidades';

    protected $fillable = [
        'codigo_especialidad',
        'nombre',
        'descripcion',
        'duracion_meses',
        'titulo_otorgado',
        'nivel',
        'requiere_practicas',
        'horas_totales',
        'estado'
    ];

    protected $casts = [
        'requiere_practicas' => 'boolean',
        'duracion_meses' => 'integer',
        'horas_totales' => 'integer'
    ];

    // Relación con cursos
    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }

    // Relación con docentes
    public function docentes()
    {
        return $this->hasMany(Docente::class);
    }

    // Scope para especialidades activas
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }
}
