<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\State;
use Illuminate\Http\JsonResponse;

class StateController extends Controller
{
    public function index(): JsonResponse
    {
        // Retorna todos os estados ordenados por nome
        return response()->json([
            'data' => State::orderBy('uf')->get()
        ]);
    }
}
