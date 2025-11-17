<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Services\V1\AuthApiService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\User\LoginRequest;
use App\Http\Resources\V1\Auth\UserResource;
use App\Http\Requests\V1\User\StoreUserRequest;

class AuthController extends Controller
{
    protected AuthApiService $authService;

    public function __construct(AuthApiService $authService)
    {
        $this->authService = $authService;
    }

    public function register(StoreUserRequest $request)
    {
        $data = $request->validated();
        [$user, $token] = $this->authService->register($data);

        return $this->registerResponse(new UserResource($user),$token);
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        [$user, $token] = $this->authService->login($data);

        return $this->loginResponse(new UserResource($user), $token);
    }

    public function user(Request $request)
    {
        return $this->successResponse('User retrieved successfully', new UserResource($request->user()));
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());
        return $this->logoutResponse();
    }
}

// {
//     "name": "John Doe",
//     "email": "john@example.com",
//     "password": "password",
//     "password_confirmation": "password"
// }

