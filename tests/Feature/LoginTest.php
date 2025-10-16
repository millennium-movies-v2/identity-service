<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_login_returns_200(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);

        $userData = [
            'email' => $user->email,
            'password' => 'password',
        ];

        $response = $this->postJson("/login", $userData);

        $response->assertStatus(200);
    }

    public function test_login_returns_user_json_structure()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);

        $userData = [
            'email' => $user->email,
            'password' => 'password',
        ];

        $response = $this->postJson('/login', $userData);

        $response->assertJsonStructure([
            'user' => [
                'id',
                'forename',
                'surname',
                'email'
            ],
            'token'
        ]);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create();

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertJsonStructure(['token']);
    }

    public function test_user_can_not_login_with_invalid_password()
    {
        $user = User::factory()->create();

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
    }
}
