<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Gates para control de acceso por roles
        Gate::define('gestionar-docentes', function ($user) {
            return in_array($user->rol, ['administrador', 'coordinador']);
        });

        Gate::define('gestionar-usuarios', function ($user) {
            return $user->rol === 'administrador';
        });

        Gate::define('ver-reportes-completos', function ($user) {
            return in_array($user->rol, ['administrador', 'coordinador']);
        });

        Gate::define('registrar-asistencia', function ($user) {
            return in_array($user->rol, ['administrador', 'coordinador', 'secretaria']);
        });
    }
}
