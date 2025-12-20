<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAddressRequest;
use App\Models\User;
use App\Services\AddressService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class AddressController extends Controller
{
    protected AddressService $service;

    public function __construct(AddressService $service)
    {
        $this->service = $service;
    }

    //Cria endereço e vincula ao usuário
    public function storeForUser(
        StoreAddressRequest $request,
        User $user
    ): JsonResponse {
        $address = $this->service->createForUser(
            $user,
            $request->validated()
        );

        return response()->json([
            'message' => 'Address created and linked successfully',
            'data' => $address->load('city.state')
        ], 201);
    }
}
