<?php

namespace App\Services\Auth;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class TokenService
{
    public function generate(User $user): string
    {
        return JWTAuth::fromUser($user);
    }
}
