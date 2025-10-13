<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_register_returns_201(): void
    {
        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];

        $response = $this->postJson("/register", $userData);

        $response->assertStatus(201);
    }

    public function test_registration_returns_user_json_structure()
    {
        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];

        $response = $this->postJson('/register', $userData);

        $response->assertJsonStructure([
            'user' =>
                [
                    'id',
                    'forename',
                    'surname',
                    'email'
                ],
            'token'
        ]);
    }

    public function test_registration_saves_user_in_database()
    {
        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];

        $this->postJson('/register', $userData);

        $this->assertDatabaseHas('users', ['email' => $userData['email']]);
    }

    public function test_registration_hashes_password()
    {
        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];

        $this->postJson('/register', $userData);
        $user = User::query()->where('email', $userData['email'])->first();

        $this->assertTrue(Hash::check($userData['password'], $user->password));
    }

    public function test_registration_fails_with_missing_forename()
    {
        $userData = [
            'forename' => '',
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];
        $response = $this->postJson('/register', $userData);

        $response->assertJsonValidationErrors('forename');
    }

    public function test_registration_fails_with_missing_surname()
    {
        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => '',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];
        $response = $this->postJson('/register', $userData);

        $response->assertJsonValidationErrors('surname');
    }

    public function test_registration_fails_with_invalid_email()
    {
        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => 'invalid-email',
            'password' => $this->faker->password(),
        ];

        $response = $this->postJson('/register', $userData);

        $response->assertJsonValidationErrors('email');
    }

    public function test_registration_fails_with_weak_password()
    {
        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => '123'
        ];

        $response = $this->postJson('/register', $userData);

        $response->assertJsonValidationErrors('password');
    }

    public function test_registration_fails_for_duplicate_email()
    {
        $email = $this->faker->email();
        User::factory()->create(['email' => $email]);

        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $email,
            'password' => $this->faker->password(),
        ];

        $response = $this->postJson('/register', $userData);

        $response->assertStatus(422);
    }
    public function test_registration_duplicate_email_returns_validation_error()
    {
        $email = $this->faker->email();
        User::factory()->create(['email' => $email]);

        $userData = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $email,
            'password' => $this->faker->password(),
        ];

        $response = $this->postJson('/register', $userData);
        $response->assertJsonValidationErrors('email');
    }
}
