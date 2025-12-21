<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UserSearchRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller{
    
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        return response()->json([
            'message' => 'Usuário criado com sucesso!',
            'data' => new UserResource($user->load('profile')),
        ], 201);
    }
    
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->validated());

        return response()->json([
            'message' => 'Usuário atualizado com successo!',
            'data' => new UserResource($user->load('profile')),
        ]);
    }

    public function index(UserSearchRequest $request)
    {
        $users = $this->userService->search($request->validated());

        if ($users->isEmpty()) {
            return response()->json([
                'message' => 'Nenhum usuário encontrado com os filtros informados.',
                'data' => []
            ], 404);
        }

        return UserResource::collection($users);
    }

    public function destroy($id): JsonResponse
    {
        $result = $this->userService->deleteById($id);

        return response()->json([
            'message' => $result['message']
        ], $result['status']);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'data'=> new UserResource($user->load(['profile', 'addresses.city.state']))
        ]);
    }
    
}


