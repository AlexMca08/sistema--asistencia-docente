<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    /** @use HasFactory<\Database\Factories\CursoFactory> */
    use HasFactory;

    protected $fillable = [
        'codigo_curso',
        'nombre',
        'descripcion',
        'horas_academicas',
        'creditos',
        'especialidad_id',
        'modalidad',
        'estado',
        'prerequisitos'
    ];

    protected $casts = [
        'horas_academicas' => 'integer',
        'creditos' => 'integer',
        'prerequisitos' => 'array'
    ];

    // Relación con especialidad
    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }

    // Relación con horarios
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    // Scope para cursos activos
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    // Scope por modalidad
    public function scopePorModalidad($query, $modalidad)
    {
        return $query->where('modalidad', $modalidad);
    }
}
