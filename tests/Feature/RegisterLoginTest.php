<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RegisterLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_then_login()
    {
        // Register
        $register = $this->postJson('/api/register', [
            'nama' => 'Bryan',
            'email' => 'bryan@test.com',
            'password' => 'password123'
        ]);

        $register->assertStatus(201);

        // Login
        $login = $this->postJson('/api/login', [
            'email' => 'bryan@test.com',
            'password' => 'password123'
        ]);

        $login->assertStatus(200)
              ->assertJsonStructure(['token','user']);
    }
}
