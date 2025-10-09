<?php

namespace App\Services\Auth;

use App\Models\User;

class TokenService
{
    public function generateAuthToken(User $user): string
    {
        return $user->id . "auth_token";
    }
}
