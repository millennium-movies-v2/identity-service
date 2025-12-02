<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_that_get_me_returns_a_user_object(): void
    {
        $user = User::factory()->create();

        $response = $this
        ->actingAs($user)
        ->get('/me');

        $response
        ->assertJsonStructure([
            'data' => [
                'id',
                'forename',
                'surname',
                'email'
                ]
            ]);
    }

    public function test_that_authenticated_user_can_update_their_profile(): void
    {
        $user = User::factory()
            ->create([
                'forename' => 'John',
                'surname' => 'Doe',
                'email' => 'old@example.com',
            ]);

        $payload = [
                'forename' => 'NewName',
                'surname' => 'UpdatedSurname',
                'email' => 'new@example.com',
            ];

        $response = $this
        ->actingAs($user)
        ->putJson('/me', $payload); $response
        ->assertOk()
        ->assertJsonPath('data.forename', 'NewName')
        ->assertJsonPath('data.surname', 'UpdatedSurname')
        ->assertJsonPath('data.email', 'new@example.com');

        $this->assertDatabaseHas('users', [
                'id' => $user->id,
                'forename' => 'NewName',
                'surname' => 'UpdatedSurname',
                'email' => 'new@example.com',
            ]);
    }
}
