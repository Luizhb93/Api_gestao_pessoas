<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Models\Addresse;
use App\Models\User;
use App\Services\AddressService;
use Illuminate\Http\JsonResponse;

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
            'message' => 'Endereço criado com successo!',
            'data' => $address->load('city.state')
        ], 201);
    }

    public function update(UpdateAddressRequest $request, Addresse $address)
    {
        $address->update($request->validated());
        return response()->json(['message' => 'Endereço atualizado!']);
    }

    public function destroy(Addresse $address)
    {
        $address->delete();
        return response()->json(['message' => 'Endereço removido!'], 204);
    }
}
