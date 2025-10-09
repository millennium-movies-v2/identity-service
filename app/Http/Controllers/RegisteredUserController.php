<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RegisteredUserController extends Controller
{
    public function store(Request $request): Response|ResponseFactory
    {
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
