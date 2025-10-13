<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = [
            'user' => [
                'id' => 'user-id',
                'forename' => 'Joe',
                'surname' => 'Bloggs',
                'email' => 'joe.bloggs@example.com',
            ],
            'token' => 'token'
        ];
        return response()->json($data);
    }

}
