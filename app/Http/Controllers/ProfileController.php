<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Resources\UserProfileResource;
use App\Services\Auth\UserService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function show(Request $request): UserProfileResource
    {
        $user = $this->userService->getAuthenticatedUser($request->user()->id);

        return new UserProfileResource($user);
    }

    public function update(ProfileUpdateRequest $request): UserProfileResource
    {
        $user = $this->userService->updateProfile($request->user()->id, $request->dto());

        return new UserProfileResource($user);
    }
}
