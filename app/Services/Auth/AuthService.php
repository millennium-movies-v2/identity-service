<?php

namespace App\Services\Auth;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class AuthService
{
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
