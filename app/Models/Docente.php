<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Docente extends Model
{
    /** @use HasFactory<\Database\Factories\DocenteFactory> */
    use HasFactory;

    protected $fillable = [
        'codigo_docente',
        'dni',
        'nombres',
        'apellidos',
        'email',
        'telefono',
        'estado',
        'especialidad',
        'especialidad_id',
        'direccion',
        'fecha_ingreso'
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'estado' => 'string'
    ];

    // Relación con especialidad
    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class);
    }

    // Relación con horarios
    public function horarios(): HasMany
    {
        return $this->hasMany(Horario::class);
    }

    // Relación con asistencias
    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute(): string
    {
        return $this->nombres . ' ' . $this->apellidos;
    }

    // Scope para docentes activos
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    // Scope para buscar por nombre o código
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombres', 'LIKE', "%{$termino}%")
              ->orWhere('apellidos', 'LIKE', "%{$termino}%")
              ->orWhere('codigo_docente', 'LIKE', "%{$termino}%")
              ->orWhere('dni', 'LIKE', "%{$termino}%");
        });
    }
}
