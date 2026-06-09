<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseApiController
{
    public function __construct(protected UserRepository $users) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->users->create($request->validated());

        $user->assignRole('user');

        $token = $user->createToken('api')->accessToken;

        $user->load('roles');

        return $this->sendResponse([
            'user'         => new UserResource($user),
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ], 'Registered successfully.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = $this->users->findByLogin($request->input('login'));

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return $this->sendError('Invalid credentials.', 401);
        }

        $token = $user->createToken('api')->accessToken;

        $user->load('roles');

        return $this->sendResponse([
            'user'         => new UserResource($user),
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ], 'Logged in successfully.');
    }

    public function logout(): JsonResponse
    {
        request()->user()->token()->revoke();

        return $this->sendEmptyResponse('Logged out successfully.');
    }
}
