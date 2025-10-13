<?php

namespace App\Http\Controllers;

use App\DTO\RegisterUserDTO;
use App\Http\Requests\RegisterUserRequest;
use App\Services\Auth\UserService;
use Illuminate\Http\JsonResponse;

class RegisteredUserController extends Controller
{
    public function __construct(protected UserService $userService)
    {
    }

    public function store(RegisterUserRequest $request): JsonResponse
    {
        $dto = new RegisterUserDTO($request->validated());

        $result = $this->userService->register($dto);

        return response()->json($result, 201);
    }
}
