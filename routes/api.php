<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Visitor\VisitorController;
use App\Http\Controllers\Api\Auth\AuthController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
// Permite máximo 15 peticiones por minuto desde la misma IP

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('throttle:15,1')->group(function () {
    Route::get('/visitor/landing-page', [VisitorController::class, 'index']);
    Route::post('/visitor/register', [VisitorController::class, 'store']);
});
