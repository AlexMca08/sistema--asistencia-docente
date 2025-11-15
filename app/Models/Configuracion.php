<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    /** @use HasFactory<\Database\Factories\ConfiguracionFactory> */
    use HasFactory;

    protected $table = 'configuraciones';

    protected $fillable = [
        'clave',
        'nombre',
        'descripcion',
        'valor',
        'tipo',
        'categoria',
        'es_publica',
        'es_editable',
        'modificado_por'
    ];

    protected $casts = [
        'es_publica' => 'boolean',
        'es_editable' => 'boolean'
    ];

    // Relación con usuario que modificó
    public function modificadoPor()
    {
        return $this->belongsTo(User::class, 'modificado_por');
    }

    // Scope para configuraciones públicas
    public function scopePublicas($query)
    {
        return $query->where('es_publica', true);
    }

    // Scope por categoría
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    // Método para obtener valor tipado
    public function getValorTipadoAttribute()
    {
        return match($this->tipo) {
            'boolean' => filter_var($this->valor, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $this->valor,
            'json' => json_decode($this->valor, true),
            'date' => \Carbon\Carbon::parse($this->valor),
            default => $this->valor
        };
    }
}
