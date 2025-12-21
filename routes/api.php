<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\StateController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{user}', [UserController::class, 'update']);
Route::get('/users', [UserController::class, 'index']);
Route::delete('/users/{user}', [UserController::class, 'destroy']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::post('/users/{user}/addresses',[AddressController::class, 'storeForUser']);

Route::get('/states', [StateController::class, 'index']);
Route::get('/states/{state}/cities', [CityController::class, 'getByState']);
Route::apiResource('/addresses', AddressController::class)->only(['update', 'destroy']);
Route::get('/profiles', [ProfileController::class, 'index']);