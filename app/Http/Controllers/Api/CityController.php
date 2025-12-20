<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\Citie;
use Illuminate\Http\JsonResponse;

class CityController extends Controller
{
    public function getByState($stateId): JsonResponse
    {
        // Busca cidades que pertencem ao estado selecionado
        $cities = Citie::where('state_id', $stateId)
                       ->orderBy('name')
                       ->get();
        return CityResource::collection($cities)->response();
    }
}
