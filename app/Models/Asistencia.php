<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    /** @use HasFactory<\Database\Factories\AsistenciaFactory> */
    use HasFactory;

    protected $fillable = [
        'docente_id',
        'horario_id',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'estado',
        'observaciones',
        'ip_registro',
        'registrado_por'
    ];

    protected $casts = [
        'fecha' => 'date',
        'hora_entrada' => 'datetime:H:i:s',
        'hora_salida' => 'datetime:H:i:s',
        'estado' => 'string'
    ];

    // Relación con docente
    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    // Relación con horario
    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class);
    }

    // Relación con usuario que registró
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    // Scope para filtrar por fecha
    public function scopePorFecha($query, $fecha)
    {
        return $query->whereDate('fecha', $fecha);
    }

    // Scope para filtrar por estado
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    // Scope para filtrar por docente
    public function scopePorDocente($query, $docenteId)
    {
        return $query->where('docente_id', $docenteId);
    }

    // Scope para filtrar por rango de fechas
    public function scopeEntreFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
    }

    // Accessor para calcular horas trabajadas
    public function getHorasTrabajadasAttribute(): ?float
    {
        if ($this->hora_entrada && $this->hora_salida) {
            return $this->hora_entrada->diffInHours($this->hora_salida, true);
        }
        return null;
    }

    // Accessor para determinar si llegó tarde
    public function getLlegoTardeAttribute(): bool
    {
        if ($this->horario && $this->hora_entrada) {
            return $this->hora_entrada->format('H:i:s') > $this->horario->hora_entrada->format('H:i:s');
        }
        return false;
    }
}
