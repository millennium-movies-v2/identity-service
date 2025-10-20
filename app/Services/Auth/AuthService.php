<?php

namespace App\Services\Auth;

use App\Repositories\Contracts\IUserRepository;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function __construct(
        protected IUserRepository $userRepo,
        protected TokenService    $tokenService,
    )
    {
    }

    public function login(array $credentials): array
    {
        if (!$token = Auth::attempt($credentials)) {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }

        $user = Auth::user();

        return [
            'success' => true,
            'user' => $user,
            'token' => $token
        ];
    }

}
