<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario Administrador
        User::updateOrCreate(
            ['email' => 'admin@kibi.com'],
            [
                'name' => 'Administrador',
                'apellido_paterno' => 'KIBI',
                'apellido_materno' => 'Sistema',
                'email' => 'admin@kibi.com',
                'password' => Hash::make('admin123'),
                'rol' => 'administrador',
                'status' => 'activo',
                'email_verified_at' => now(),
            ]
        );

        // Usuario Marketing
        User::updateOrCreate(
            ['email' => 'marketing@kibi.com'],
            [
                'name' => 'Marketing',
                'apellido_paterno' => 'KIBI',
                'apellido_materno' => 'Equipo',
                'email' => 'marketing@kibi.com',
                'password' => Hash::make('marketing123'),
                'rol' => 'marketing',
                'status' => 'activo',
                'email_verified_at' => now(),
            ]
        );

        // Usuario Normal
        User::updateOrCreate(
            ['email' => 'usuario@kibi.com'],
            [
                'name' => 'Usuario',
                'apellido_paterno' => 'KIBI',
                'apellido_materno' => 'Demo',
                'email' => 'usuario@kibi.com',
                'password' => Hash::make('usuario123'),
                'rol' => 'usuario',
                'status' => 'activo',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Usuarios creados exitosamente:');
        $this->command->info('  - Admin: admin@kibi.com / admin123');
        $this->command->info('  - Marketing: marketing@kibi.com / marketing123');
        $this->command->info('  - Usuario: usuario@kibi.com / usuario123');
    }
}
