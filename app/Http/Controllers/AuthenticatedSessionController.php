<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        protected AuthService $authService
    )
    {
    }

    public function store(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        if (!$result['success']) {
            return response()->json(['message' => $result['message']], 401);
        }

        return response()->json($result);
    }

}
