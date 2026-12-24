<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NexusAcademyAuthRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_nexus_academy_login_route_renders_its_view(): void
    {
        $this->get('/nexus-academy/login')->assertOk();
    }

    public function test_user_can_register_with_supported_default_role(): void
    {
        $response = $this->post('/nexus-academy/register', [
            'name' => 'Juan',
            'apellido_paterno' => 'Pérez',
            'apellido_materno' => 'García',
            'email' => 'juan@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'terms' => 'on',
        ]);

        $response->assertRedirect('/nexus-academy/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'juan@example.com',
            'status' => 'activo',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'juan@example.com',
            'rol' => 'usuario',
        ]);
    }
}
