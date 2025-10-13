<?php

namespace Tests\Unit\Services\Auth;

use App\Models\User;
use App\Services\Auth\TokenService;
use Mockery;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class TokenServiceTest extends TestCase
{
    public function test_generate_returns_token()
    {
        $user = Mockery::mock(User::class);

        JWTAuth::shouldReceive('fromUser')
            ->with($user)
            ->andReturn('fake-jwt-token');

        $service = new TokenService();
        $token = $service->generate($user);

        $this->assertEquals('fake-jwt-token', $token);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
