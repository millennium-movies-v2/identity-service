<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;

class RegisteredUserController extends Controller
{
    public function store(RegisterUserRequest $request): Response|ResponseFactory
    {
        User::query()->create($request->validated());

        return response([
            'user' => [
                'id' => 'id',
                'forename' => 'forename',
                'surname' => 'surname',
                'email' => 'email',
            ],
            'token' => 'forename',
        ],
            status: 201);
    }
}
