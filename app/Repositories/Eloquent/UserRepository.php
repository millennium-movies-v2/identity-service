<?php

namespace App\Repositories\Eloquent;

use App\DTO\UpdateProfileDTO;
use App\Models\User;
use App\Repositories\Contracts\IUserRepository;

class UserRepository implements IUserRepository
{

    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function findById(string $id): User
    {
        return User::query()->findOrFail($id);
    }

    public function update(string $id, UpdateProfileDTO $data): User
    {
        $user = User::query()->findOrFail($id);

        $user->forename = $data->forename;
        $user->surname  = $data->surname;
        $user->email    = $data->email;

        $user->save();

        return $user;
    }
}
