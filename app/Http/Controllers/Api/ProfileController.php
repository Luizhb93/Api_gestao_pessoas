<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProfileController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        // Retorna todos os perfis ordenados por nome
        $profiles = Profile::orderBy('profile_name', 'asc')->get();
        
        return ProfileResource::collection($profiles);
    }
}
