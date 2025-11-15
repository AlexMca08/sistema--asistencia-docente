<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Administrador CETPRO',
            'email' => 'admin@cetpro.edu.pe',
            'password' => bcrypt('admin123'),
            'rol' => 'administrador',
            'estado' => 'activo',
            'telefono' => '999888777',
            'email_verified_at' => now(),
        ]);

        \App\Models\User::create([
            'name' => 'Coordinador Académico',
            'email' => 'coordinador@cetpro.edu.pe',
            'password' => bcrypt('coord123'),
            'rol' => 'coordinador',
            'estado' => 'activo',
            'telefono' => '999888666',
            'email_verified_at' => now(),
        ]);

        \App\Models\User::create([
            'name' => 'Secretaria General',
            'email' => 'secretaria@cetpro.edu.pe',
            'password' => bcrypt('secre123'),
            'rol' => 'secretaria',
            'estado' => 'activo',
            'telefono' => '999888555',
            'email_verified_at' => now(),
        ]);
    }
}
