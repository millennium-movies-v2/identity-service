<?php

namespace Tests\Unit\Services\Auth;

use App\DTO\RegisterUserDTO;
use App\Models\User;
use App\Repositories\Eloquent\UserRepository;
use App\Services\Auth\TokenService;
use App\Services\Auth\UserService;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use WithFaker;

    protected $userRepo;
    protected $tokenService;
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userRepo = Mockery::mock(UserRepository::class);
        $this->tokenService = Mockery::mock(TokenService::class);
        $this->service = new UserService($this->userRepo, $this->tokenService);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_register_creates_user()
    {
        $data = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];

        $dto = new RegisterUserDTO($data);

        $userMock = Mockery::mock(User::class);
        $this->userRepo->shouldReceive('create')->andReturn($userMock);
        $this->tokenService->shouldReceive('generate')->andReturn('fake-jwt');

        $result = $this->service->register($dto);

        $this->assertEquals($userMock, $result['user']);
    }

    public function test_register_returns_token()
    {
        $data = [
            'forename' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $this->faker->password(),
        ];

        $dto = new RegisterUserDTO($data);

        $this->userRepo->shouldReceive('findByEmail')->andReturn(null);
        $userMock = Mockery::mock(User::class);
        $this->userRepo->shouldReceive('create')->andReturn($userMock);
        $this->tokenService->shouldReceive('generate')->andReturn('fake-jwt');

        $result = $this->service->register($dto);

        $this->assertEquals('fake-jwt', $result['token']);
    }
}
