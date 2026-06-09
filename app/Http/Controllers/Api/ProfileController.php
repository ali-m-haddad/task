<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends BaseApiController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load('roles');

        return $this->sendResponse(new UserResource($user), 'Profile retrieved successfully.');
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->userRepository->update($request->validated(), $request->user()->id);

        return $this->sendResponse(new UserResource($user), 'Profile updated successfully.');
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        if (!Hash::check($request->input('current_password'), $request->user()->password)) {
            return $this->sendError('The current password is incorrect.', 422);
        }

        $this->userRepository->update(
            ['password' => $request->input('password')],
            $request->user()->id
        );

        return $this->sendEmptyResponse('Password changed successfully.');
    }
}
