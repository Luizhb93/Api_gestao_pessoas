<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Symfony\Component\HttpFoundation\JsonResponse;

class UserController extends Controller
{
    public function store(StoreUserRequest $request): JsonResponse{
        $user = User::create($request->validated());

        return response()->json([
            'message' => 'User created successfully',
            'data' => $user->load('profile'),
        ], 201);
    }
    
    public function update(UpdateUserRequest $request, User $user): JsonResponse{
        $user->update($request->validated());
        
        return response()->json([
            'message' => 'User updated successfully',
            'data' => $user->load('profile'),
        ]);
    }
}
