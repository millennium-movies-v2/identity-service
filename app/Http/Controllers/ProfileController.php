<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserProfileResource;
use App\Services\Auth\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;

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

    public function update(Request $request)
    {
        $validated = $request->validate([
            'forename' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($request->user()->id),
            ],
        ]);

        $request->user()->fill($validated);

        $request->user()->save();

        return new UserProfileResource($request->user());
    }
}
