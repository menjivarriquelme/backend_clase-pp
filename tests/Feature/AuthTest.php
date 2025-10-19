<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User; // Corregido
use Illuminate\Support\Str;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_registrar_usuarios()
    {
        $userData = [
            "name" => "Test User",
            "email" => Str::random(5) . "@example.com",
            "password" => "12345678",
            "password_confirmation" => "12345678"
        ];

        $response = $this->postJson('/api/register', $userData);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'user' => ['id', 'name', 'email', 'created_at'],
                     'token'
                 ])
                 ->assertJson([
                     'user' => [
                         'name' => $userData['name'],
                         'email' => $userData['email']
                     ]
                 ]);

        $this->assertDatabaseHas('users', [
            'email' => $userData['email']
        ]);
    }

    public function test_login_user()
    {
        $user = User::factory()->create([
            'password' => bcrypt('12345678')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => '12345678'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'user',
                     'token'
                 ])
                 ->assertJson([
                     'user' => [
                         'id' => $user->id,
                         'email' => $user->email
                     ]
                 ]);
    }

    public function test_logout_user()
    {
        $user = User::factory()->create([
            'password' => bcrypt('12345678')
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => '12345678'
        ]);

        $token = $loginResponse->json('token');


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/logout');

        $response->assertStatus(200)
                 ->assertJson([
                     'message' => 'Sesión cerrada correctamente.'
                 ]);
    }
}
