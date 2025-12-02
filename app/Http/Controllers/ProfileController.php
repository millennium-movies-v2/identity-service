<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserProfileResource;
use App\Services\Auth\UserService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function show(Request $request)
    {
        $user = $this->userService->getAuthenticatedUser($request->user()->id);

        return new UserProfileResource($user);
    }
}
