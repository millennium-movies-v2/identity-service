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
}
