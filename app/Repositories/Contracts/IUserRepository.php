<?php

namespace App\Repositories\Contracts;

use App\DTO\UpdateProfileDTO;
use App\Models\User;

interface IUserRepository
{
    function create(array $data): User;

    function findByEmail(string $email): ?User;

    function findById(string $id): User;

    function update(string $id, UpdateProfileDTO $data): User;
}
