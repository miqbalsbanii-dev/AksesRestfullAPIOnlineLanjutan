<?php

use App\Http\Controllers\Api\MenuServiceController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Selamat datang di Kitchen-Synch Laravel RESTful API (Modul 12 - Full CRUD)',
        'framework' => 'Laravel '.app()->version(),
        'error' => false,
    ]);
});

// User & Auth Endpoints
Route::get('/login', [UserController::class, 'login']);
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show'])->whereNumber('id');
Route::post('/users', [UserController::class, 'register']);
Route::put('/users', [UserController::class, 'update']);
Route::put('/users/photo', [UserController::class, 'updatePhoto']);
Route::post('/users/photo', [UserController::class, 'updatePhoto']);
Route::delete('/users/{id}', [UserController::class, 'destroy'])->whereNumber('id');

// Menu / Service CRUD Endpoints (selaras dengan Retrofit Modul 12)
Route::get('/services', [MenuServiceController::class, 'index']);
Route::get('/menus', [MenuServiceController::class, 'index']);
Route::get('/userServices/{id}', [MenuServiceController::class, 'byUser'])->whereNumber('id');
Route::get('/userMenus/{id}', [MenuServiceController::class, 'byUser'])->whereNumber('id');
Route::get('/services/{id}', [MenuServiceController::class, 'byUser'])->whereNumber('id');
Route::post('/services', [MenuServiceController::class, 'store']);
Route::put('/services', [MenuServiceController::class, 'updateWithImage']);
Route::put('/services/{id}', [MenuServiceController::class, 'updateWithoutImage'])->whereNumber('id');
Route::delete('/services/{id}', [MenuServiceController::class, 'destroy'])->whereNumber('id');
