<?php

namespace App\Services\Auth;

use App\Repositories\Contracts\IUserRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function __construct(
        protected IUserRepository $userRepo,
        protected TokenService    $tokenService,
    )
    {
    }

    /**
     * @throws AuthenticationException
     */
    public function login(array $credentials): array
    {
        if (!$token = Auth::attempt($credentials)) {
            throw new AuthenticationException('Invalid credentials.');
        }

        $user = Auth::user();

        return [
            'user' => $user,
            'token' => $token
        ];
    }

}
