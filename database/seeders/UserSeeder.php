<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario Administrador
        User::create([
            'name' => 'Administrador',
            'apellido_paterno' => 'Sistema',
            'apellido_materno' => 'KIBI',
            'email' => 'admin@kibi.com',
            'password' => Hash::make('password'),
            'rol' => 'administrador',
            'status' => 'activo',
            'email_verified_at' => now(),
        ]);

        // Usuario Marketing
        User::create([
            'name' => 'Marketing',
            'apellido_paterno' => 'Usuario',
            'apellido_materno' => 'KIBI',
            'email' => 'marketing@kibi.com',
            'password' => Hash::make('password'),
            'rol' => 'marketing',
            'status' => 'activo',
            'email_verified_at' => now(),
        ]);

        // Usuario Empleado
        User::create([
            'name' => 'Empleado',
            'apellido_paterno' => 'Usuario',
            'apellido_materno' => 'KIBI',
            'email' => 'empleado@kibi.com',
            'password' => Hash::make('password'),
            'rol' => 'empleado',
            'status' => 'activo',
            'email_verified_at' => now(),
        ]);
    }
}

