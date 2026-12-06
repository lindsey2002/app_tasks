<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_connexion(): void
    {
        // 1. Implementer: Creation d'un utilisateur de test
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // 2. Appel Api post  /api/login
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        // 3. Branche succes tatut 200 ok + token
        $response->assertStatus(200)
                 ->assertJsonStructure([
                    'token',
                    'user' => ['id', 'name', 'email'],
                 ]);
    }

    public function test_echec_connexion(): void
    {

        // 1. Implementer: Creation d'un utilisateur de test
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
        ]);

        // 2. Erreur identifiants incorrects
        $response = $this->postJson('/api/login', [
            'email' => 'tste@example.com',
            'password' => 'password123',
        ]);

        // 3. Branche else status 401 unauthorized
        $response->assertStatus(401)
                 ->assertJson(['message' => 'Identifiants incorrects.',]);
    }
}
