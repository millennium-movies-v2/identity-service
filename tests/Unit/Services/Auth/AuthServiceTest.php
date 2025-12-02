<?php

namespace Tests\Unit\Services\Auth;

use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    protected AuthService $authService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->authService = new AuthService();
    }

    public function test_login_success_returns_user()
    {
        $credentials = ['email' => 'test@example.com', 'password' => 'secret'];
        $mockUser = (object)['id' => 1, 'name' => 'Test User'];

        Auth::shouldReceive('attempt')
            ->once()
            ->with($credentials)
            ->andReturn('mock-token');

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($mockUser);

        $result = $this->authService->login($credentials);

        $this->assertEquals($mockUser, $result['user']);
    }


    public function test_login_success_returns_token()
    {
        $credentials = ['email' => 'test@example.com', 'password' => 'secret'];
        $mockUser = (object)['id' => 1, 'name' => 'Test User'];

        Auth::shouldReceive('attempt')
            ->once()
            ->with($credentials)
            ->andReturn('mock-token');

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($mockUser);

        $result = $this->authService->login($credentials);

        $this->assertEquals('mock-token', $result['token']);
    }

    public function test_login_failure_throws_authentication_exception()
    {
        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Invalid credentials.');

        $credentials = ['email' => 'wrong@example.com', 'password' => 'wrong'];

        Auth::shouldReceive('attempt')
            ->once()
            ->with($credentials)
            ->andReturn(false);

        $this->authService->login($credentials);
    }
}
