<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface IUserRepository
{
    function create(array $data): User;

    function findByEmail(string $email): ?User;

    function findById(string $id): User;
}
