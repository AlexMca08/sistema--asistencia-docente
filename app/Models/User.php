<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'estado',
        'telefono',
        'ultimo_acceso'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ultimo_acceso' => 'datetime',
            'rol' => 'string',
            'estado' => 'string'
        ];
    }

    // Relación con asistencias registradas
    public function asistenciasRegistradas()
    {
        return $this->hasMany(Asistencia::class, 'registrado_por');
    }

    // Scope para usuarios activos
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    // Scope para filtrar por rol
    public function scopePorRol($query, $rol)
    {
        return $query->where('rol', $rol);
    }

    // Método para verificar si es administrador
    public function esAdministrador(): bool
    {
        return $this->rol === 'administrador';
    }

    // Método para verificar si es coordinador
    public function esCoordinador(): bool
    {
        return $this->rol === 'coordinador';
    }

    // Método para verificar si es secretaria
    public function esSecretaria(): bool
    {
        return $this->rol === 'secretaria';
    }
}
