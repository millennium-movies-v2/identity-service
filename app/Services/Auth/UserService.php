<?php

namespace App\Services\Auth;

use App\DTO\RegisterUserDTO;
use App\DTO\UpdateProfileDTO;
use App\Models\User;
use App\Repositories\Contracts\IUserRepository;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        protected IUserRepository $userRepo,
        protected TokenService    $tokenService,
    )
    {
    }

    public function register(RegisterUserDTO $dto): array
    {
        $userData = $dto->toArray();
        $userData['password'] = Hash::make($userData['password']);

        $user = $this->userRepo->create($userData);

        $token = $this->tokenService->generate($user);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function getAuthenticatedUser(string $id): ?User
    {
        return $this->userRepo->findById($id);
    }

    public function updateProfile(string $id, UpdateProfileDTO $data): User
    {
        return $this->userRepo->update($id, $data);
    }

}
