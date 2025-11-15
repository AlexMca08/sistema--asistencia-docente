<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Horario extends Model
{
    /** @use HasFactory<\Database\Factories\HorarioFactory> */
    use HasFactory;

    protected $fillable = [
        'docente_id',
        'curso_id',
        'dia_semana',
        'hora_entrada',
        'hora_salida',
        'aula',
        'turno',
        'estado'
    ];

    protected $casts = [
        'hora_entrada' => 'datetime:H:i',
        'hora_salida' => 'datetime:H:i',
        'estado' => 'string'
    ];

    // Relación con docente
    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    // Relación con curso
    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    // Relación con asistencias
    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    // Scope para horarios activos
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    // Scope para filtrar por día
    public function scopePorDia($query, $dia)
    {
        return $query->where('dia_semana', $dia);
    }

    // Scope para filtrar por turno
    public function scopePorTurno($query, $turno)
    {
        return $query->where('turno', $turno);
    }

    // Accessor para mostrar el horario formateado
    public function getHorarioFormateadoAttribute(): string
    {
        return $this->hora_entrada->format('H:i') . ' - ' . $this->hora_salida->format('H:i');
    }
}
